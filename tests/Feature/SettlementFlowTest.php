<?php

namespace Tests\Feature;

use App\Models\Settlement;
use App\Models\Statement;
use App\Services\PaymentProcessor;
use Illuminate\Support\Carbon;

class SettlementFlowTest extends FareSystemTestCase
{
    /**
     * Three KES 50 payments with a KES 10 fee each: the Sacco is owed KES 30.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->giveRule('per_passenger', 10);

        foreach (['ABCDE12345', 'FGHIJ67890', 'KLMNO13579'] as $code) {
            app(PaymentProcessor::class)->process('0722000111', $this->message($code));
        }
    }

    private function generateStatements()
    {
        return $this->actingAs($this->admin)->post(route('admin.statements.generate'), [
            'period_start' => Carbon::today()->subDays(6)->toDateString(),
            'period_end' => Carbon::today()->toDateString(),
        ]);
    }

    private function settle(Statement $statement, float $amount, string $code)
    {
        return $this->actingAs($this->owner->user)->post(
            route('owner.settlements.store', $statement),
            ['amount' => $amount, 'mpesa_code' => $code]
        );
    }

    public function test_a_statement_adds_up_the_sacco_fees(): void
    {
        $this->generateStatements()->assertRedirect(route('admin.statements.index'));

        $this->assertSame(1, Statement::count());
        $this->assertSame('30.00', Statement::first()->total_owed);
    }

    public function test_generating_twice_does_not_bill_the_same_fees_again(): void
    {
        $this->generateStatements();
        $this->generateStatements();

        $this->assertSame(1, Statement::count());
    }

    public function test_an_owner_can_record_a_settlement_which_starts_as_pending(): void
    {
        $this->generateStatements();
        $statement = Statement::first();

        $this->settle($statement, 30, 'abcde99999')->assertRedirect(route('owner.statements'));

        $settlement = Settlement::first();
        $this->assertSame('ABCDE99999', $settlement->mpesa_code);
        $this->assertSame('pending', $settlement->status);

        // Nothing counts as paid until the administrator confirms it
        $this->assertSame('unpaid', Statement::first()->displayStatus());
    }

    public function test_an_owner_cannot_pay_more_than_is_owed(): void
    {
        $this->generateStatements();

        $this->settle(Statement::first(), 31, 'ABCDE99999')->assertSessionHasErrors('amount');

        $this->assertSame(0, Settlement::count());
    }

    public function test_pending_payments_count_towards_what_can_still_be_recorded(): void
    {
        $this->generateStatements();
        $statement = Statement::first();

        $this->settle($statement, 20, 'ABCDE99999');
        $this->settle($statement, 15, 'FGHIJ88888')->assertSessionHasErrors('amount');

        $this->assertSame(1, Settlement::count());
    }

    public function test_the_same_settlement_code_cannot_be_used_twice(): void
    {
        $this->generateStatements();
        $statement = Statement::first();

        $this->settle($statement, 10, 'ABCDE99999');
        $this->settle($statement, 10, 'ABCDE99999')->assertSessionHasErrors('mpesa_code');

        $this->assertSame(1, Settlement::count());
    }

    public function test_confirming_the_full_amount_marks_the_statement_as_paid(): void
    {
        $this->generateStatements();
        $this->settle(Statement::first(), 30, 'ABCDE99999');

        $this->actingAs($this->admin)
            ->post(route('admin.settlements.confirm', Settlement::first()))
            ->assertRedirect(route('admin.settlements.index'));

        $this->assertSame('confirmed', Settlement::first()->status);
        $this->assertSame($this->admin->id, Settlement::first()->confirmed_by);
        $this->assertSame('paid', Statement::first()->status);
        $this->assertSame('paid', Statement::first()->displayStatus());
    }

    public function test_a_confirmed_partial_payment_leaves_a_balance(): void
    {
        $this->generateStatements();
        $this->settle(Statement::first(), 10, 'ABCDE99999');

        $this->actingAs($this->admin)->post(route('admin.settlements.confirm', Settlement::first()));

        $statement = Statement::first()->load('settlements');

        $this->assertSame('unpaid', $statement->status);
        $this->assertSame(2000, $statement->balanceCents());
    }

    public function test_a_rejected_settlement_does_not_reduce_the_balance(): void
    {
        $this->generateStatements();
        $this->settle(Statement::first(), 30, 'ABCDE99999');

        $this->actingAs($this->admin)->post(route('admin.settlements.reject', Settlement::first()));

        $statement = Statement::first()->load('settlements');

        $this->assertSame('rejected', Settlement::first()->status);
        $this->assertSame(3000, $statement->balanceCents());
    }

    public function test_a_settlement_that_was_already_decided_cannot_be_decided_again(): void
    {
        $this->generateStatements();
        $this->settle(Statement::first(), 30, 'ABCDE99999');

        $this->actingAs($this->admin)->post(route('admin.settlements.confirm', Settlement::first()));

        $this->actingAs($this->admin)
            ->post(route('admin.settlements.reject', Settlement::first()))
            ->assertStatus(422);

        $this->assertSame('confirmed', Settlement::first()->status);
    }

    public function test_an_unpaid_statement_past_its_due_date_is_overdue(): void
    {
        $statement = Statement::create([
            'vehicle_id' => $this->vehicle->id,
            'period_start' => Carbon::today()->subDays(20)->toDateString(),
            'period_end' => Carbon::today()->subDays(14)->toDateString(),
            'total_owed' => '30.00',
            'status' => 'unpaid',
        ]);

        $this->assertSame('overdue', $statement->displayStatus());

        $this->artisan('statements:flag-overdue')->assertExitCode(0);

        $this->assertSame('overdue', $statement->fresh()->status);
    }

    public function test_a_recent_statement_is_not_overdue(): void
    {
        $statement = Statement::create([
            'vehicle_id' => $this->vehicle->id,
            'period_start' => Carbon::today()->subDays(6)->toDateString(),
            'period_end' => Carbon::today()->toDateString(),
            'total_owed' => '30.00',
            'status' => 'unpaid',
        ]);

        $this->assertSame('unpaid', $statement->displayStatus());
    }
}
