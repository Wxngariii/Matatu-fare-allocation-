<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeRule;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class FeeRuleController extends Controller
{
    public function index(): View
    {
        $saccoId = auth()->user()->sacco_id;
        $today = Carbon::today();

        $rules = FeeRule::with('vehicle')
            ->where('sacco_id', $saccoId)
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get();

        // For each scope (the whole Sacco, or one vehicle), find the rule the system will actually use today
        $winnerIds = $rules->pluck('vehicle_id')->unique()->map(
            fn ($vehicleId) => FeeRule::winningRule($saccoId, $vehicleId, $today)?->id
        )->filter()->all();

        $statuses = $rules->mapWithKeys(fn (FeeRule $rule) => [$rule->id => $this->statusOf($rule, $winnerIds, $today)]);

        // What each vehicle will be charged today
        $vehicleRules = Vehicle::where('sacco_id', $saccoId)
            ->orderBy('plate_number')
            ->get()
            ->map(function (Vehicle $vehicle) use ($saccoId, $today) {
                $vehicleRule = FeeRule::winningRule($saccoId, $vehicle->id, $today);
                $rule = $vehicleRule ?? FeeRule::winningRule($saccoId, null, $today);

                return [
                    'plate' => $vehicle->plate_number,
                    'rule' => $rule,
                    'source' => $vehicleRule ? 'Rule for this vehicle' : 'Sacco-wide rule',
                ];
            });

        return view('admin.fee-rules.index', compact('rules', 'statuses', 'vehicleRules'));
    }

    public function create(): View
    {
        return view('admin.fee-rules.create', ['vehicles' => $this->saccoVehicles()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rule_type' => ['required', 'in:per_passenger,percentage,daily_target'],
            'value' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'vehicle_id' => ['nullable', 'integer'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);

        if ($data['rule_type'] === 'percentage' && $data['value'] > 100) {
            return back()->withInput()->withErrors(['value' => 'A percentage cannot be more than 100.']);
        }

        $saccoId = auth()->user()->sacco_id;
        $vehicleId = null;

        if (! empty($data['vehicle_id'])) {
            $vehicle = $this->saccoVehicles()->firstWhere('id', (int) $data['vehicle_id']);
            abort_if($vehicle === null, 422, 'Choose a vehicle from your Sacco.');
            $vehicleId = $vehicle->id;
        }

        $today = Carbon::today();
        $previous = FeeRule::winningRule($saccoId, $vehicleId, $today);

        $rule = FeeRule::create([
            'sacco_id' => $saccoId,
            'vehicle_id' => $vehicleId,
            'rule_type' => $data['rule_type'],
            'value' => $data['value'],
            'effective_from' => $data['effective_from'],
            'effective_to' => $data['effective_to'] ?? null,
        ]);

        return redirect()->route('admin.fee-rules.index')->with(...$this->savedMessage($rule, $previous, $today));
    }

    /**
     * End a rule: the system stops using it straight away. The rule stays in the list
     * for the record, and payments already recorded are not changed.
     */
    public function end(FeeRule $feeRule): RedirectResponse
    {
        abort_unless($feeRule->sacco_id === auth()->user()->sacco_id, 404);

        if ($feeRule->ended_at !== null) {
            return redirect()->route('admin.fee-rules.index')->with('warning', 'This rule has already been ended.');
        }

        $feeRule->update(['ended_at' => now()]);

        return redirect()->route('admin.fee-rules.index')->with(
            'status',
            'Rule ended: ' . $feeRule->description() . '. The system will no longer use it. Payments already recorded are not changed.'
        );
    }

    /**
     * @return array{0: string, 1: string}  the message type and the message
     */
    private function savedMessage(FeeRule $rule, ?FeeRule $previous, Carbon $today): array
    {
        if ($rule->effective_from->gt($today)) {
            return ['status', 'Fee rule saved. It will start on ' . $rule->effective_from->format('d M Y') . '.'];
        }

        if ($previous !== null && $previous->id !== $rule->id) {
            return ['warning', 'Fee rule saved. It now replaces the earlier rule (' . $previous->description()
                . '), which is no longer used. If the earlier rule was a mistake, you can end it from the list.'];
        }

        return ['status', 'Fee rule saved and now in force.'];
    }

    private function statusOf(FeeRule $rule, array $winnerIds, Carbon $today): string
    {
        if ($rule->ended_at !== null) {
            return 'ended';
        }

        if ($rule->effective_from->gt($today)) {
            return 'scheduled';
        }

        if ($rule->effective_to !== null && $rule->effective_to->lt($today)) {
            return 'expired';
        }

        return in_array($rule->id, $winnerIds, true) ? 'in_force' : 'replaced';
    }

    private function saccoVehicles()
    {
        return Vehicle::where('sacco_id', auth()->user()->sacco_id)->orderBy('plate_number')->get();
    }
}
