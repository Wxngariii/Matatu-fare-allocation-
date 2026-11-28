<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\FeeRule;
use App\Models\HeldMessage;
use App\Models\Sacco;
use App\Services\PaymentProcessor;

class FeeRuleManagementTest extends FareSystemTestCase
{
    private function pay(string $code = 'ABCDE12345'): array
    {
        return app(PaymentProcessor::class)->process('0722000111', $this->message($code));
    }

    public function test_when_two_rules_start_on_the_same_day_the_one_added_last_is_used(): void
    {
        $this->giveRule('percentage', 50);   // the mistake
        $this->giveRule('percentage', 20);   // the correction

        $this->pay();

        $this->assertSame('10.00', Allocation::where('party', 'sacco')->first()->amount);
    }

    public function test_an_ended_rule_is_no_longer_used(): void
    {
        $wrong = $this->giveRule('percentage', 50);
        $right = $this->giveRule('per_passenger', 10);

        $this->actingAs($this->admin)
            ->post(route('admin.fee-rules.end', $right))
            ->assertRedirect(route('admin.fee-rules.index'));

        // With the newer rule ended, the earlier one is back in force
        $this->pay();
        $this->assertSame('25.00', Allocation::where('party', 'sacco')->first()->amount);

        $this->assertNotNull($right->fresh()->ended_at);
        $this->assertNull($wrong->fresh()->ended_at);
    }

    public function test_payments_are_held_when_the_only_rule_has_been_ended(): void
    {
        $rule = $this->giveRule('percentage', 50);

        $this->actingAs($this->admin)->post(route('admin.fee-rules.end', $rule));

        $result = $this->pay();

        $this->assertSame('held', $result['status']);
        $this->assertSame(1, HeldMessage::count());
    }

    public function test_the_fee_rules_page_shows_which_rule_is_in_force(): void
    {
        $this->giveRule('percentage', 50);
        $this->giveRule('percentage', 20);

        $this->actingAs($this->admin)->get(route('admin.fee-rules.index'))
            ->assertOk()
            ->assertSee('In force')
            ->assertSee('Replaced');
    }

    public function test_an_administrator_cannot_end_another_saccos_rule(): void
    {
        $other = Sacco::create(['name' => 'Other Sacco', 'settlement_interval' => 'weekly']);

        $rule = FeeRule::create([
            'sacco_id' => $other->id,
            'rule_type' => 'percentage',
            'value' => 10,
            'effective_from' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($this->admin)->post(route('admin.fee-rules.end', $rule))->assertNotFound();

        $this->assertNull($rule->fresh()->ended_at);
    }
}
