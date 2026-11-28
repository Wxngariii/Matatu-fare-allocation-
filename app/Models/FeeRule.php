<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class FeeRule extends Model
{
    protected $fillable = [
        'sacco_id', 'vehicle_id', 'rule_type', 'value',
        'effective_from', 'effective_to', 'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'ended_at' => 'datetime',
        ];
    }

    public function sacco(): BelongsTo
    {
        return $this->belongsTo(Sacco::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Rules that could be used on a date: not ended, already started and not yet finished.
     */
    public static function inForce(int $saccoId, Carbon $date): Builder
    {
        $day = $date->toDateString();

        return static::where('sacco_id', $saccoId)
            ->whereNull('ended_at')
            ->whereDate('effective_from', '<=', $day)
            ->where(function ($query) use ($day) {
                $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $day);
            });
    }

    /**
     * The one rule the system will use for a vehicle (or for the whole Sacco when $vehicleId is null).
     * The most recent start date wins. If two rules start on the same day, the one added last wins.
     */
    public static function winningRule(int $saccoId, ?int $vehicleId, Carbon $date): ?self
    {
        $query = static::inForce($saccoId, $date)
            ->orderByDesc('effective_from')
            ->orderByDesc('id');

        return $vehicleId === null
            ? $query->whereNull('vehicle_id')->first()
            : $query->where('vehicle_id', $vehicleId)->first();
    }

    /**
     * A plain-words description, for example "20.00% of each payment".
     */
    public function description(): string
    {
        $value = number_format((float) $this->value, 2);

        return match ($this->rule_type) {
            'per_passenger' => "KES {$value} per passenger payment",
            'percentage' => "{$value}% of each payment",
            'daily_target' => "Daily target of KES {$value}",
            default => $this->rule_type,
        };
    }
}
