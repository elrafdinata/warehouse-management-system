<?php

namespace App\Models;

use App\Traits\Approvable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequest extends Model
{
    use HasFactory, SoftDeletes, Approvable;

    protected $approvalTitle = 'Permintaan Pembelian';
    protected $documentNumberField = 'pr_number';
    protected $requesterField = 'requester_id';

    protected $approvalFlow = [
        ['role' => 'supervisor', 'label' => 'Supervisor Gudang'],
        ['role' => 'manager',    'label' => 'Manager Gudang'],
        ['role' => 'direktur',   'label' => 'Direktur Operasional'],
    ];

    protected $fillable = [
        'pr_number', 'request_date', 'required_date', 'warehouse_id',
        'requester_id', 'priority', 'purpose', 'notes', 'status', 'total_value', 'approved_at',
    ];

    protected $casts = [
        'request_date' => 'date',
        'required_date' => 'date',
        'total_value' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function recalculateTotal(): void
    {
        $this->total_value = $this->items()->get()->sum(fn ($i) => $i->quantity * $i->unit_price);
        $this->saveQuietly();
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draf', 'color' => 'neutral'],
            'pending' => ['label' => 'Menunggu Persetujuan', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'revision' => ['label' => 'Perlu Revisi', 'color' => 'info'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'neutral'],
            'processed' => ['label' => 'Diproses', 'color' => 'info'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }
}
