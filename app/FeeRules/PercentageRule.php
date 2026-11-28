<?php

namespace App\FeeRules;

/**
 * A percentage of every payment, for example 10 percent.
 */
class PercentageRule extends FeeRuleCalculator
{
    public function calculateFee(int $amountCents, int $alreadyChargedCents = 0): int
    {
        $feeCents = (int) round($amountCents * $this->value / 100);

        return $this->cap($feeCents, $amountCents);
    }
}
