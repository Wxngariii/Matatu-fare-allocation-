<?php

namespace Tests\Unit;

use App\Services\PaymentParser;
use Tests\TestCase;

class PaymentParserTest extends TestCase
{
    private string $standard = 'QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.';

    public function test_it_reads_the_code_amount_and_time_from_a_standard_message(): void
    {
        $result = (new PaymentParser())->parse($this->standard);

        $this->assertSame('QGH7X8Y2KL', $result['code']);
        $this->assertSame(50.0, $result['amount']);
        $this->assertSame('2026-11-27 08:15', $result['time']->format('Y-m-d H:i'));
    }

    public function test_it_uses_the_received_amount_and_not_the_balance(): void
    {
        $result = (new PaymentParser())->parse($this->standard);

        $this->assertSame(50.0, $result['amount']);
    }

    public function test_it_reads_amounts_with_thousands_separators(): void
    {
        $result = (new PaymentParser())->parse('ABCDE12345 Confirmed. You have received Ksh1,500.50 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM.');

        $this->assertSame(1500.5, $result['amount']);
    }

    public function test_it_reads_pm_times(): void
    {
        $result = (new PaymentParser())->parse('ABCDE12345 Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 PM.');

        $this->assertSame('2026-11-27 20:15', $result['time']->format('Y-m-d H:i'));
    }

    public function test_it_returns_null_for_text_that_is_not_a_payment_message(): void
    {
        $this->assertNull((new PaymentParser())->parse('Hello, this is not a payment message.'));
    }

    public function test_it_returns_null_when_there_is_no_amount(): void
    {
        $this->assertNull((new PaymentParser())->parse('QGH7X8Y2KL Confirmed. Thank you.'));
    }

    public function test_it_returns_null_for_an_empty_message(): void
    {
        $this->assertNull((new PaymentParser())->parse('   '));
    }
}
