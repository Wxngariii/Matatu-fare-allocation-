<?php

namespace App\FeeRules;

/**
 * A fixed fee on every passenger payment, for example KES 10 per passenger.
 */
class PerPassengerRule extends FeeRuleCalculator
{
    public function calculateFee(int $amountCents, int $alreadyChargedCents = 0): int
    {
        $feeCents = (int) round($this->value * 100);

        return $this->cap($feeCents, $amountCents);
    }
}
