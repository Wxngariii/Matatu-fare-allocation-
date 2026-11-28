<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\Sacco;
use App\Models\Statement;
use App\Models\Vehicle;
use Illuminate\Support\Carbon;

/**
 * Adds up the Sacco's fees for each vehicle over a period and creates a statement.
 */
class StatementGenerator
{
    /**
     * @return array{created: int, skipped: int}
     */
    public function generate(Sacco $sacco, Carbon $start, Carbon $end): array
    {
        $from = $start->copy()->startOfDay();
        $to = $end->copy()->endOfDay();

        $created = 0;
        $skipped = 0;

        foreach (Vehicle::where('sacco_id', $sacco->id)->get() as $vehicle) {
            // Skip a vehicle that already has a statement overlapping this period,
            // so the same fees are never billed twice
            $overlaps = Statement::where('vehicle_id', $vehicle->id)
                ->whereDate('period_start', '<=', $to->toDateString())
                ->whereDate('period_end', '>=', $from->toDateString())
                ->exists();

            if ($overlaps) {
                $skipped++;
                continue;
            }

            $total = Allocation::where('party', 'sacco')
                ->whereHas('transaction', function ($query) use ($vehicle, $from, $to) {
                    $query->where('vehicle_id', $vehicle->id)
                        ->whereBetween('transaction_time', [$from, $to]);
                })
                ->sum('amount');

            if ((float) $total <= 0) {
                continue;
            }

            Statement::create([
                'vehicle_id' => $vehicle->id,
                'period_start' => $from->toDateString(),
                'period_end' => $to->toDateString(),
                'total_owed' => number_format((float) $total, 2, '.', ''),
                'status' => 'unpaid',
            ]);

            $created++;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }
}
