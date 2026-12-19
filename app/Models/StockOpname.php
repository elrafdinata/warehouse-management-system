<?php

namespace App\Models;

use App\Traits\Approvable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockOpname extends Model
{
    use HasFactory, SoftDeletes, Approvable;

    protected $approvalTitle = 'Stock Opname';
    protected $documentNumberField = 'so_number';
    protected $requesterField = 'conducted_by';

    protected $approvalFlow = [
        ['role' => 'supervisor', 'label' => 'Supervisor Gudang'],
        ['role' => 'manager',    'label' => 'Manager Gudang'],
    ];

    protected $fillable = [
        'so_number', 'warehouse_id', 'conducted_by', 'schedule_name',
        'start_date', 'end_date', 'total_items', 'checked_items',
        'status', 'summary', 'approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducted_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class);
    }

    public function getProgressPercentAttribute(): float
    {
        if ($this->total_items <= 0) return 0;
        return round(($this->checked_items / $this->total_items) * 100);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draf', 'color' => 'neutral'],
            'in_progress' => ['label' => 'Berlangsung', 'color' => 'info'],
            'pending' => ['label' => 'Menunggu Persetujuan', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'closed' => ['label' => 'Ditutup', 'color' => 'success'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'neutral'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }
}
