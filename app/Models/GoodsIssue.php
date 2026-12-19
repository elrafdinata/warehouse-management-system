<?php

namespace App\Models;

use App\Traits\Approvable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsIssue extends Model
{
    use HasFactory, SoftDeletes, Approvable;

    protected $approvalTitle = 'Pengeluaran Barang';
    protected $documentNumberField = 'gi_number';
    protected $requesterField = 'issued_by';

    protected $approvalFlow = [
        ['role' => 'supervisor', 'label' => 'Supervisor Gudang'],
        ['role' => 'manager',    'label' => 'Manager Gudang'],
    ];

    protected $fillable = [
        'gi_number', 'warehouse_id', 'issued_by', 'purpose', 'destination',
        'reference_no', 'issued_date', 'notes', 'status', 'approved_at',
    ];

    protected $casts = ['issued_date' => 'date', 'approved_at' => 'datetime'];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(GoodsIssueItem::class);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draf', 'color' => 'neutral'],
            'pending' => ['label' => 'Menunggu Persetujuan', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'released' => ['label' => 'Dikeluarkan', 'color' => 'success'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'neutral'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }
}
