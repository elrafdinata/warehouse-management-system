<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Approval extends Model
{
    use HasFactory;

    protected $fillable = [
        'approvable_type', 'approvable_id', 'document_no', 'title', 'priority',
        'requested_by', 'current_step', 'total_steps', 'status', 'finalized_at',
    ];

    protected $casts = ['finalized_at' => 'datetime'];

    public function approvable(): MorphTo
    {
        return $this->morphTo();
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(ApprovalStep::class)->orderBy('step');
    }

    public function getProgressPercentAttribute(): float
    {
        if ($this->total_steps <= 0) return 0;
        return round(($this->current_step / $this->total_steps) * 100);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => ['label' => 'Menunggu Persetujuan', 'color' => 'warning'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'revision' => ['label' => 'Perlu Revisi', 'color' => 'info'],
            default => ['label' => ucfirst($this->status), 'color' => 'neutral'],
        };
    }

    public function getPriorityBadgeAttribute(): array
    {
        return match ($this->priority) {
            'urgent' => ['label' => 'Mendesak', 'color' => 'danger'],
            'tinggi' => ['label' => 'Tinggi', 'color' => 'danger'],
            'sedang' => ['label' => 'Sedang', 'color' => 'warning'],
            'rendah' => ['label' => 'Rendah', 'color' => 'info'],
            default => ['label' => ucfirst($this->priority), 'color' => 'neutral'],
        };
    }
}
