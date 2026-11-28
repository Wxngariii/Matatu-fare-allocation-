<?php

namespace App\Services;

use Illuminate\Support\Carbon;

/**
 * Reads an M-Pesa payment confirmation message and pulls out only what the
 * system needs: the transaction code, the amount and the time.
 * Passenger names and phone numbers are never read or stored.
 */
class PaymentParser
{
    /**
     * @return array{code: string, amount: float, time: Carbon}|null  null if the message cannot be read
     */
    public function parse(string $text): ?array
    {
        $text = trim($text);

        if ($text === '') {
            return null;
        }

        // Transaction code: 10 capital letters and digits, with at least one of each
        if (! preg_match('/\b(?=[A-Z0-9]*\d)(?=[A-Z0-9]*[A-Z])[A-Z0-9]{10}\b/', $text, $codeMatch)) {
            return null;
        }

        // Amount: prefer the figure right after "received", otherwise the first amount
        $amountPattern = '(?:Kshs|Ksh|KES)\.?\s*([\d,]+(?:\.\d{1,2})?)';

        if (! preg_match('/received\s+' . $amountPattern . '/i', $text, $amountMatch)
            && ! preg_match('/' . $amountPattern . '/i', $text, $amountMatch)) {
            return null;
        }

        $amount = (float) str_replace(',', '', $amountMatch[1]);

        if ($amount <= 0) {
            return null;
        }

        return [
            'code' => $codeMatch[0],
            'amount' => $amount,
            'time' => $this->readTime($text),
        ];
    }

    /**
     * Read the time, for example "on 27/11/26 at 8:15 AM". Uses the current time if it is missing.
     */
    private function readTime(string $text): Carbon
    {
        if (preg_match('#\bon\s+(\d{1,2})/(\d{1,2})/(\d{2,4})\s+at\s+(\d{1,2}):(\d{2})\s*(AM|PM)#i', $text, $t)) {
            $year = (int) $t[3];
            if ($year < 100) {
                $year += 2000;
            }

            $hour = (int) $t[4] % 12;
            if (strtoupper($t[6]) === 'PM') {
                $hour += 12;
            }

            try {
                return Carbon::create($year, (int) $t[2], (int) $t[1], $hour, (int) $t[5]);
            } catch (\Throwable $e) {
                // fall through to the current time
            }
        }

        return Carbon::now();
    }
}
