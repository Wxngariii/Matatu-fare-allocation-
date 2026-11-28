<?php

namespace App\FeeRules;

/**
 * The Sacco is owed a fixed amount per day. It takes payments until that
 * target is reached for the day, and the owner keeps everything after that.
 */
class DailyTargetRule extends FeeRuleCalculator
{
    public function calculateFee(int $amountCents, int $alreadyChargedCents = 0): int
    {
        $targetCents = (int) round($this->value * 100);
        $stillOwed = max(0, $targetCents - $alreadyChargedCents);

        return $this->cap($stillOwed, $amountCents);
    }
}
