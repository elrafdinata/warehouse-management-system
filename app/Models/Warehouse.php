<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'type', 'manager', 'address',
        'capacity', 'capacity_unit', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function zones(): HasMany
    {
        return $this->hasMany(WarehouseZone::class);
    }

    public function racks(): HasMany
    {
        return $this->hasMany(Rack::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** Utilisasi kapasitas berdasarkan inventaris (palet estimasi) */
    public function getUtilizationPercentAttribute(): float
    {
        if ($this->capacity <= 0) return 0;
        $used = $this->inventories()->sum('quantity');
        return min(100, round(($used / $this->capacity) * 100, 1));
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'raw_material' => 'Bahan Baku',
            'quarantine' => 'Karantina',
            'production' => 'Produksi',
            'finished_goods' => 'Barang Jadi',
            default => ucfirst($this->type ?? ''),
        };
    }
}
