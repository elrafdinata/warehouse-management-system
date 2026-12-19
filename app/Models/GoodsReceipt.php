<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsReceipt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'gr_number', 'purchase_order_id', 'supplier_id', 'warehouse_id',
        'received_by', 'received_date', 'delivery_note_no', 'vehicle_plate',
        'qc_status', 'qc_notes', 'status',
    ];

    protected $casts = ['received_date' => 'date'];

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(GoodsReceiptItem::class);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draf', 'color' => 'neutral'],
            'pending_qc' => ['label' => 'Menunggu QC', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui QC', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak QC', 'color' => 'danger'],
            'received' => ['label' => 'Diterima', 'color' => 'success'],
            'finished' => ['label' => 'Selesai', 'color' => 'success'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'neutral'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }

    public function getQcStatusBadgeAttribute(): array
    {
        return match ($this->qc_status) {
            'pending' => ['label' => 'QC Menunggu', 'color' => 'warning'],
            'approved' => ['label' => 'QC Lulus', 'color' => 'success'],
            'rejected' => ['label' => 'QC Gagal', 'color' => 'danger'],
            default => ['label' => ucfirst($this->qc_status), 'color' => 'neutral'],
        };
    }
}
