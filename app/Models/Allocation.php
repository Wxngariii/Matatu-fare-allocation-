<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Allocation extends Model
{
    protected $fillable = ['transaction_id', 'party', 'amount'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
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

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
