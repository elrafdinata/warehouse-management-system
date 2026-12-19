<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'approval_id', 'step', 'role_name', 'label',
        'approver_id', 'action', 'comment', 'ip_address', 'user_agent', 'acted_at',
    ];

    protected $casts = ['acted_at' => 'datetime'];

    public function approval(): BelongsTo
    {
        return $this->belongsTo(Approval::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function getActionBadgeAttribute(): array
    {
        return match ($this->action) {
            'pending' => ['label' => 'Menunggu', 'color' => 'neutral'],
            'approved' => ['label' => 'Disetujui', 'color' => 'success'],
            'rejected' => ['label' => 'Ditolak', 'color' => 'danger'],
            'revision' => ['label' => 'Revisi', 'color' => 'info'],
            default => ['label' => ucfirst($this->action), 'color' => 'neutral'],
        };
    }
}
