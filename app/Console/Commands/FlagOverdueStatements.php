<?php

namespace App\Console\Commands;

use App\Models\Statement;
use Illuminate\Console\Command;

class FlagOverdueStatements extends Command
{
    protected $signature = 'statements:flag-overdue';

    protected $description = 'Mark unpaid statements as overdue once their due date has passed';

    public function handle(): int
    {
        $count = 0;

        Statement::with('vehicle.sacco', 'settlements')
            ->where('status', 'unpaid')
            ->get()
            ->each(function (Statement $statement) use (&$count) {
                if ($statement->displayStatus() === 'overdue') {
                    $statement->update(['status' => 'overdue']);
                    $count++;
                }
            });

        $this->info("{$count} statement(s) marked overdue.");

        return self::SUCCESS;
    }
}
