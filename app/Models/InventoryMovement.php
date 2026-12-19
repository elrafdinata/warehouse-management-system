<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_type', 'reference_id', 'movement_no',
        'raw_material_id', 'warehouse_id', 'batch_id', 'type',
        'quantity', 'quantity_before', 'quantity_after',
        'user_id', 'reason', 'moved_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'quantity_before' => 'decimal:3',
        'quantity_after' => 'decimal:3',
        'moved_at' => 'datetime',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'in' => 'Barang Masuk',
            'out' => 'Barang Keluar',
            'transfer' => 'Transfer',
            'adjustment' => 'Penyesuaian',
            'reservation' => 'Reservasi',
            'return' => 'Retur',
            'production' => 'Produksi',
            'destroyed' => 'Dimusnahkan',
            'expired' => 'Kedaluwarsa',
            default => ucfirst($this->type),
        };
    }
}
