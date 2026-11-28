<?php

namespace App\FeeRules;

use App\Models\FeeRule;
use InvalidArgumentException;

/**
 * Parent class of all fee rules. Money is handled in cents (whole numbers)
 * so that no rounding errors build up.
 */
abstract class FeeRuleCalculator
{
    public function __construct(protected float $value)
    {
    }

    /**
     * Work out the Sacco's fee for one payment.
     *
     * @param int $amountCents         the payment amount in cents
     * @param int $alreadyChargedCents what the Sacco has already taken from this vehicle today
     * @return int the Sacco's fee in cents (never more than the payment)
     */
    abstract public function calculateFee(int $amountCents, int $alreadyChargedCents = 0): int;

    /**
     * Choose the right subclass for a stored fee rule.
     */
    public static function for(FeeRule $rule): self
    {
        $value = (float) $rule->value;

        return match ($rule->rule_type) {
            'per_passenger' => new PerPassengerRule($value),
            'percentage' => new PercentageRule($value),
            'daily_target' => new DailyTargetRule($value),
            default => throw new InvalidArgumentException("Unknown fee rule type: {$rule->rule_type}"),
        };
    }

    /**
     * A fee can never be negative or more than the payment itself.
     */
    protected function cap(int $feeCents, int $amountCents): int
    {
        return max(0, min($feeCents, $amountCents));
    }
}
