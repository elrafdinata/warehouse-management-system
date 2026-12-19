<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RawMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'barcode', 'category_id', 'default_supplier_id', 'unit_id',
        'type', 'reorder_point', 'safety_stock', 'unit_price',
        'has_expiry', 'requires_qc', 'storage_condition', 'description', 'status',
    ];

    protected $casts = [
        'reorder_point' => 'decimal:3',
        'safety_stock' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'has_expiry' => 'boolean',
        'requires_qc' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function defaultSupplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'default_supplier_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /** Total stok (semua gudang) */
    public function getTotalStockAttribute(): float
    {
        return (float) $this->inventories()->sum('quantity');
    }

    /** Total stok tersedia (dikurangi reservasi) */
    public function getAvailableStockAttribute(): float
    {
        return (float) ($this->inventories()->sum('quantity') - $this->inventories()->sum('reserved_quantity'));
    }

    public function getStockStatusAttribute(): string
    {
        $total = $this->total_stock;
        if ($total <= 0) return 'habis';
        if ($total <= $this->reorder_point) return 'menipis';
        return 'aman';
    }

    public function getStatusBadgeAttribute(): array
    {
        $st = $this->stock_status;
        return match ($st) {
            'habis' => ['label' => 'Stok Habis', 'color' => 'danger'],
            'menipis' => ['label' => 'Stok Menipis', 'color' => 'warning'],
            default => ['label' => 'Stok Aman', 'color' => 'success'],
        };
    }
}
