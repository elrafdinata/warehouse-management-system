<?php

namespace App\Models;

use App\Traits\Approvable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAdjustment extends Model
{
    use HasFactory, SoftDeletes, Approvable;

    protected $approvalTitle = 'Penyesuaian Stok';
    protected $documentNumberField = 'sa_number';
    protected $requesterField = 'requested_by';

    protected $approvalFlow = [
        ['role' => 'supervisor', 'label' => 'Supervisor Gudang'],
        ['role' => 'manager',    'label' => 'Manager Gudang'],
    ];

    protected $fillable = [
        'sa_number', 'warehouse_id', 'requested_by', 'reason', 'description',
        'status', 'approved_at',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockAdjustmentItem::class);
    }

    public function getReasonLabelAttribute(): string
    {
        return match ($this->reason) {
            'damage' => 'Kerusakan',
            'lost' => 'Kehilangan',
            'correction' => 'Koreksi Sistem',
            'expired' => 'Kedaluwarsa',
            'transfer' => 'Transfer',
            'other' => 'Lainnya',
            default => ucfirst($this->reason ?? ''),
        };
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draf', 'color' => 'neutral'],
            'pending' => ['label' => 'Menunggu Persetujuan', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'applied' => ['label' => 'Diterapkan', 'color' => 'success'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'neutral'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }
}
