<?php

namespace App\Services;

use App\FeeRules\FeeRuleCalculator;
use App\Models\Allocation;
use App\Models\FeeRule;
use App\Models\HeldMessage;
use App\Models\Transaction;
use App\Models\Vehicle;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Takes a payment confirmation message and either records it in the ledger
 * (split between the owner and the Sacco), rejects it as a duplicate, or
 * holds it for the Sacco administrator to review.
 */
class PaymentProcessor
{
    public function __construct(private PaymentParser $parser)
    {
    }

    /**
     * Process a message that arrived for a Pochi la Biashara number.
     *
     * @return array{status: string, message: string}  status is processed, duplicate or held
     */
    public function process(string $pochiNumber, string $messageText): array
    {
        $parsed = $this->parser->parse($messageText);

        if ($parsed === null) {
            return $this->hold($messageText, 'The message could not be read (no transaction code or amount found).');
        }

        if (Transaction::where('mpesa_code', $parsed['code'])->exists()) {
            return $this->duplicate($parsed['code']);
        }

        $vehicle = $this->findVehicle($pochiNumber);

        if ($vehicle === null) {
            return $this->hold($messageText, "The Pochi number {$pochiNumber} is not registered to any vehicle.");
        }

        $result = $this->record($vehicle, $parsed);

        if ($result['status'] === 'no_rule') {
            return $this->hold($messageText, $result['message']);
        }

        return $result;
    }

    /**
     * Process a held message after the administrator has chosen its vehicle.
     *
     * @return array{status: string, message: string}  status is processed, duplicate, unreadable or no_rule
     */
    public function processForVehicle(Vehicle $vehicle, string $messageText): array
    {
        $parsed = $this->parser->parse($messageText);

        if ($parsed === null) {
            return ['status' => 'unreadable', 'message' => 'The message still cannot be read.'];
        }

        if (Transaction::where('mpesa_code', $parsed['code'])->exists()) {
            return $this->duplicate($parsed['code']);
        }

        return $this->record($vehicle, $parsed);
    }

    /**
     * Split the payment and save it in the ledger.
     */
    private function record(Vehicle $vehicle, array $parsed): array
    {
        $rule = $this->findActiveRule($vehicle, $parsed['time']);

        if ($rule === null) {
            return [
                'status' => 'no_rule',
                'message' => "No fee rule is in force for vehicle {$vehicle->plate_number}.",
            ];
        }

        $amountCents = (int) round($parsed['amount'] * 100);
        $alreadyCharged = $this->saccoFeeSoFarToday($vehicle, $parsed['time']);

        $saccoCents = FeeRuleCalculator::for($rule)->calculateFee($amountCents, $alreadyCharged);
        $ownerCents = $amountCents - $saccoCents;

        try {
            // The payment and both parts of its split are saved together, or not at all
            DB::transaction(function () use ($vehicle, $parsed, $amountCents, $ownerCents, $saccoCents) {
                $transaction = Transaction::create([
                    'vehicle_id' => $vehicle->id,
                    'mpesa_code' => $parsed['code'],
                    'amount' => $this->money($amountCents),
                    'transaction_time' => $parsed['time'],
                    'status' => 'processed',
                ]);

                Allocation::create([
                    'transaction_id' => $transaction->id,
                    'party' => 'owner',
                    'amount' => $this->money($ownerCents),
                ]);

                Allocation::create([
                    'transaction_id' => $transaction->id,
                    'party' => 'sacco',
                    'amount' => $this->money($saccoCents),
                ]);
            });
        } catch (QueryException $e) {
            // 1062 is MySQL's code for a duplicate value in a unique column
            if (($e->errorInfo[1] ?? null) === 1062) {
                return $this->duplicate($parsed['code']);
            }

            throw $e;
        }

        return [
            'status' => 'processed',
            'message' => "Payment {$parsed['code']} recorded for {$vehicle->plate_number}: "
                . 'owner KES ' . number_format($ownerCents / 100, 2)
                . ', Sacco KES ' . number_format($saccoCents / 100, 2) . '.',
        ];
    }

    /**
     * Find the fee rule in force on the payment date. A rule for the vehicle
     * comes first, then the Sacco-wide rule. The most recent start date wins.
     */
    private function findActiveRule(Vehicle $vehicle, Carbon $time): ?FeeRule
    {
        $date = $time->toDateString();

        $inForce = FeeRule::where('sacco_id', $vehicle->sacco_id)
            ->whereDate('effective_from', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date);
            });

        $rule = (clone $inForce)
            ->where('vehicle_id', $vehicle->id)
            ->orderByDesc('effective_from')
            ->first();

        return $rule ?? (clone $inForce)
            ->whereNull('vehicle_id')
            ->orderByDesc('effective_from')
            ->first();
    }

    /**
     * What the Sacco has already taken from this vehicle on the payment day, in cents.
     */
    private function saccoFeeSoFarToday(Vehicle $vehicle, Carbon $time): int
    {
        $sum = Allocation::where('party', 'sacco')
            ->whereHas('transaction', function ($query) use ($vehicle, $time) {
                $query->where('vehicle_id', $vehicle->id)
                    ->whereDate('transaction_time', $time->toDateString());
            })
            ->sum('amount');

        return (int) round(((float) $sum) * 100);
    }

    /**
     * Find a vehicle by Pochi number, whether it was typed as 0712..., 254712... or +254712...
     */
    private function findVehicle(string $pochiNumber): ?Vehicle
    {
        $digits = preg_replace('/\D/', '', $pochiNumber);
        $local = preg_match('/^254(\d{9})$/', $digits, $m) ? '0' . $m[1] : $digits;

        if (! preg_match('/^0\d{9}$/', $local)) {
            return Vehicle::where('pochi_number', trim($pochiNumber))->first();
        }

        $forms = [$local, '254' . substr($local, 1), '+254' . substr($local, 1)];

        return Vehicle::whereIn('pochi_number', $forms)->first();
    }

    private function hold(string $messageText, string $reason): array
    {
        HeldMessage::create([
            'message_text' => $messageText,
            'reason' => $reason,
            'review_status' => 'pending',
        ]);

        return ['status' => 'held', 'message' => "Message held for review: {$reason}"];
    }

    private function duplicate(string $code): array
    {
        return ['status' => 'duplicate', 'message' => "Rejected: transaction {$code} was already recorded."];
    }

    private function money(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
