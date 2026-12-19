<?php

namespace App\Models;

use App\Traits\Approvable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes, Approvable;

    protected $approvalTitle = 'Pesanan Pembelian';
    protected $documentNumberField = 'po_number';
    protected $requesterField = 'purchaser_id';

    protected $approvalFlow = [
        ['role' => 'manager',  'label' => 'Manager Gudang'],
        ['role' => 'direktur', 'label' => 'Direktur Operasional'],
    ];

    protected $fillable = [
        'po_number', 'purchase_request_id', 'supplier_id', 'purchaser_id',
        'order_date', 'expected_delivery_date', 'subtotal', 'discount',
        'tax_percent', 'tax_amount', 'shipping_cost', 'grand_total',
        'payment_terms', 'notes', 'status', 'approved_at',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'purchaser_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function goodsReceipts(): HasMany
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    public function recalculateTotals(): void
    {
        $this->subtotal = $this->items()->get()->sum(fn ($i) => $i->line_total);
        $afterDiscount = $this->subtotal - $this->discount;
        $this->tax_amount = $afterDiscount * ($this->tax_percent / 100);
        $this->grand_total = $afterDiscount + $this->tax_amount + $this->shipping_cost;
        $this->saveQuietly();
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draf', 'color' => 'neutral'],
            'pending' => ['label' => 'Menunggu Persetujuan', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'sent' => ['label' => 'Dikirim ke Pemasok', 'color' => 'info'],
            'partial' => ['label' => 'Penerimaan Sebagian', 'color' => 'warning'],
            'received' => ['label' => 'Diterima', 'color' => 'success'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'neutral'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }
}
