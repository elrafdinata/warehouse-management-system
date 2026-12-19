<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'legal_name', 'pic_name', 'pic_phone', 'email',
        'address', 'city', 'npwp', 'payment_terms', 'lead_time_days',
        'rating', 'status',
    ];

    protected $casts = ['rating' => 'decimal:2', 'lead_time_days' => 'decimal:1'];

    public function rawMaterials(): HasMany
    {
        return $this->hasMany(RawMaterial::class, 'default_supplier_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function goodsReceipts(): HasMany
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'aktif' => ['label' => 'Aktif', 'color' => 'success'],
            'nonaktif' => ['label' => 'Tidak Aktif', 'color' => 'neutral'],
            'blacklist' => ['label' => 'Daftar Hitam', 'color' => 'danger'],
            'pending' => ['label' => 'Menunggu', 'color' => 'warning'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }

    public function getRatingStarsAttribute(): string
    {
        $full = (int) round((float) $this->rating);
        return str_repeat('★', $full) . str_repeat('☆', max(0, 5 - $full));
    }
}
