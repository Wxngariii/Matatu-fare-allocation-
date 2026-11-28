<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = ['vehicle_id', 'mpesa_code', 'amount', 'transaction_time', 'status'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_time' => 'datetime',
        ];
    }

    /**
     * Ledger entries are permanent: they can be created but never changed or removed.
     */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new \LogicException('Ledger entries cannot be edited.');
        });

        static::deleting(function () {
            throw new \LogicException('Ledger entries cannot be deleted.');
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class);
    }
}
