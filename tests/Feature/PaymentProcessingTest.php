<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\HeldMessage;
use App\Models\Transaction;
use App\Services\PaymentProcessor;

class PaymentProcessingTest extends FareSystemTestCase
{
    private function processor(): PaymentProcessor
    {
        return app(PaymentProcessor::class);
    }

    public function test_a_per_passenger_fee_splits_the_payment(): void
    {
        $this->giveRule('per_passenger', 10);

        $result = $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->assertSame('processed', $result['status']);
        $this->assertSame(1, Transaction::count());
        $this->assertSame('40.00', Allocation::where('party', 'owner')->first()->amount);
        $this->assertSame('10.00', Allocation::where('party', 'sacco')->first()->amount);
    }

    public function test_a_percentage_fee_splits_the_payment(): void
    {
        $this->giveRule('percentage', 20);

        $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->assertSame('40.00', Allocation::where('party', 'owner')->first()->amount);
        $this->assertSame('10.00', Allocation::where('party', 'sacco')->first()->amount);
    }

    public function test_a_daily_target_is_taken_until_it_is_met(): void
    {
        $this->giveRule('daily_target', 100);

        foreach (['ABCDE12345', 'FGHIJ67890', 'KLMNO13579'] as $code) {
            $this->processor()->process('0722000111', $this->message($code));
        }

        $transactions = Transaction::with('allocations')->orderBy('id')->get();

        $sacco = $transactions->map(fn ($t) => $t->allocations->firstWhere('party', 'sacco')->amount)->all();
        $owner = $transactions->map(fn ($t) => $t->allocations->firstWhere('party', 'owner')->amount)->all();

        $this->assertSame(['50.00', '50.00', '0.00'], $sacco);
        $this->assertSame(['0.00', '0.00', '50.00'], $owner);
    }

    public function test_a_vehicle_rule_is_used_before_the_sacco_wide_rule(): void
    {
        $this->giveRule('per_passenger', 10);
        $this->giveRule('per_passenger', 5, $this->vehicle);

        $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->assertSame('5.00', Allocation::where('party', 'sacco')->first()->amount);
    }

    public function test_the_same_transaction_code_is_never_counted_twice(): void
    {
        $this->giveRule('per_passenger', 10);

        $first = $this->processor()->process('0722000111', $this->message('ABCDE12345'));
        $second = $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->assertSame('processed', $first['status']);
        $this->assertSame('duplicate', $second['status']);
        $this->assertSame(1, Transaction::count());
        $this->assertSame(2, Allocation::count());
    }

    public function test_a_message_for_an_unregistered_pochi_number_is_held(): void
    {
        $this->giveRule('per_passenger', 10);

        $result = $this->processor()->process('0799999999', $this->message('ABCDE12345'));

        $this->assertSame('held', $result['status']);
        $this->assertSame(0, Transaction::count());
        $this->assertSame(1, HeldMessage::count());
        $this->assertStringContainsString('not registered', HeldMessage::first()->reason);
    }

    public function test_an_unreadable_message_is_held(): void
    {
        $this->giveRule('per_passenger', 10);

        $result = $this->processor()->process('0722000111', 'hello this is not a payment message');

        $this->assertSame('held', $result['status']);
        $this->assertSame(0, Transaction::count());
        $this->assertStringContainsString('could not be read', HeldMessage::first()->reason);
    }

    public function test_a_payment_is_held_when_no_fee_rule_is_in_force(): void
    {
        $result = $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->assertSame('held', $result['status']);
        $this->assertSame(0, Transaction::count());
        $this->assertStringContainsString('No fee rule', HeldMessage::first()->reason);
    }

    public function test_pochi_numbers_are_matched_in_any_common_format(): void
    {
        $this->giveRule('per_passenger', 10);

        $a = $this->processor()->process('+254722000111', $this->message('ABCDE12345'));
        $b = $this->processor()->process('254722000111', $this->message('FGHIJ67890'));

        $this->assertSame('processed', $a['status']);
        $this->assertSame('processed', $b['status']);
        $this->assertSame(2, Transaction::count());
    }

    public function test_a_held_message_can_be_assigned_to_a_vehicle_later(): void
    {
        $this->giveRule('per_passenger', 10);
        $this->processor()->process('0799999999', $this->message('ABCDE12345'));

        $held = HeldMessage::first();
        $result = $this->processor()->processForVehicle($this->vehicle, $held->message_text);

        $this->assertSame('processed', $result['status']);
        $this->assertSame(1, Transaction::count());
    }

    public function test_passenger_details_are_not_stored(): void
    {
        $this->giveRule('per_passenger', 10);

        $text = 'ABCDE12345 Confirmed. You have received Ksh50.00 from JOHN KAMAU 0755123456 on '
            . now()->format('d/m/y') . ' at 9:00 AM. New business balance is Ksh0.00.';

        $this->processor()->process('0722000111', $text);

        $stored = json_encode(Transaction::all()->toArray()) . json_encode(Allocation::all()->toArray());

        $this->assertStringNotContainsString('JOHN', $stored);
        $this->assertStringNotContainsString('KAMAU', $stored);
        $this->assertStringNotContainsString('0755123456', $stored);
    }

    public function test_a_ledger_transaction_cannot_be_edited(): void
    {
        $this->giveRule('per_passenger', 10);
        $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->expectException(\LogicException::class);

        Transaction::first()->update(['amount' => 1]);
    }

    public function test_a_ledger_transaction_cannot_be_deleted(): void
    {
        $this->giveRule('per_passenger', 10);
        $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->expectException(\LogicException::class);

        Transaction::first()->delete();
    }

    public function test_a_ledger_allocation_cannot_be_edited(): void
    {
        $this->giveRule('per_passenger', 10);
        $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->expectException(\LogicException::class);

        Allocation::first()->update(['amount' => 1]);
    }

    public function test_a_ledger_allocation_cannot_be_deleted(): void
    {
        $this->giveRule('per_passenger', 10);
        $this->processor()->process('0722000111', $this->message('ABCDE12345'));

        $this->expectException(\LogicException::class);

        Allocation::first()->delete();
    }
}
