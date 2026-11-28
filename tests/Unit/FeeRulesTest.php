<?php

namespace Tests\Unit;

use App\FeeRules\DailyTargetRule;
use App\FeeRules\PercentageRule;
use App\FeeRules\PerPassengerRule;
use PHPUnit\Framework\TestCase;

class FeeRulesTest extends TestCase
{
    public function test_per_passenger_rule_charges_a_fixed_fee(): void
    {
        $rule = new PerPassengerRule(10.0);

        $this->assertSame(1000, $rule->calculateFee(5000));
    }

    public function test_per_passenger_fee_is_never_more_than_the_payment(): void
    {
        $rule = new PerPassengerRule(100.0);

        $this->assertSame(5000, $rule->calculateFee(5000));
    }

    public function test_percentage_rule_takes_a_share_of_the_payment(): void
    {
        $rule = new PercentageRule(10.0);

        $this->assertSame(500, $rule->calculateFee(5000));
    }

    public function test_percentage_rule_rounds_to_the_nearest_cent(): void
    {
        $rule = new PercentageRule(10.0);

        // 10% of 3333 cents is 333.3, which rounds to 333
        $this->assertSame(333, $rule->calculateFee(3333));
    }

    public function test_daily_target_takes_the_whole_payment_while_target_is_far(): void
    {
        $rule = new DailyTargetRule(100.0);

        $this->assertSame(5000, $rule->calculateFee(5000, 0));
    }

    public function test_daily_target_only_takes_what_is_still_owed(): void
    {
        $rule = new DailyTargetRule(100.0);

        // KES 80 already taken today, so only KES 20 of this KES 50 payment is owed
        $this->assertSame(2000, $rule->calculateFee(5000, 8000));
    }

    public function test_daily_target_takes_nothing_once_the_target_is_met(): void
    {
        $rule = new DailyTargetRule(100.0);

        $this->assertSame(0, $rule->calculateFee(5000, 10000));
    }
}
