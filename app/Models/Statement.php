<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Statement extends Model
{
    protected $fillable = ['vehicle_id', 'period_start', 'period_end', 'total_owed', 'status'];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'total_owed' => 'decimal:2',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(Settlement::class);
    }

    public function totalCents(): int
    {
        return (int) round(((float) $this->total_owed) * 100);
    }

    /**
     * What the owner has paid that the Sacco administrator has confirmed, in cents.
     */
    public function confirmedCents(): int
    {
        return $this->sumSettlements('confirmed');
    }

    /**
     * What the owner has reported paying that is still waiting for confirmation, in cents.
     */
    public function pendingCents(): int
    {
        return $this->sumSettlements('pending');
    }

    /**
     * What is still owed after confirmed settlements, in cents.
     */
    public function balanceCents(): int
    {
        return max(0, $this->totalCents() - $this->confirmedCents());
    }

    /**
     * The date by which the fee should be settled: one settlement interval after the period ends.
     */
    public function dueDate(): Carbon
    {
        $interval = $this->vehicle?->sacco?->settlement_interval ?? 'weekly';

        $days = match ($interval) {
            'daily' => 1,
            'monthly' => 30,
            default => 7,
        };

        return $this->period_end->copy()->addDays($days);
    }

    /**
     * paid, overdue or unpaid, worked out from the settlements and the due date.
     */
    public function displayStatus(): string
    {
        if ($this->balanceCents() <= 0) {
            return 'paid';
        }

        return now()->greaterThan($this->dueDate()->endOfDay()) ? 'overdue' : 'unpaid';
    }

    private function sumSettlements(string $status): int
    {
        $sum = $this->settlements->where('status', $status)->sum('amount');

        return (int) round(((float) $sum) * 100);
    }
}
