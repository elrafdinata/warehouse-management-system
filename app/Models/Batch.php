<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'raw_material_id', 'batch_number', 'supplier_id', 'reference_no',
        'manufactured_at', 'expired_at', 'status',
    ];

    protected $casts = [
        'manufactured_at' => 'date',
        'expired_at' => 'date',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** Hari menuju expired */
    public function getDaysToExpiryAttribute(): ?int
    {
        return $this->expired_at?->diffInDays(now());
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expired_at && $this->expired_at->diffInDays(now()) <= 30;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expired_at && $this->expired_at->isPast();
    }
}
