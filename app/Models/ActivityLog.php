<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'user_name', 'action', 'subject_type', 'subject_id',
        'description', 'properties', 'ip_address', 'user_agent',
    ];

    protected $casts = ['properties' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'create' => 'Menambah',
            'update' => 'Memperbarui',
            'delete' => 'Menghapus',
            'approve' => 'Menyetujui',
            'reject' => 'Menolak',
            'login' => 'Masuk',
            'logout' => 'Keluar',
            'export' => 'Mengekspor',
            'print' => 'Mencetak',
            'restore' => 'Memulihkan',
            'backup' => 'Mencadangkan',
            default => ucfirst($this->action ?? ''),
        };
    }

    public function getActionBadgeAttribute(): array
    {
        return match ($this->action) {
            'create', 'approve', 'restore' => ['color' => 'success', 'icon' => 'plus'],
            'update' => ['color' => 'info', 'icon' => 'pencil'],
            'delete', 'reject' => ['color' => 'danger', 'icon' => 'x'],
            'login' => ['color' => 'info', 'icon' => 'log-in'],
            'logout' => ['color' => 'neutral', 'icon' => 'log-out'],
            'export', 'print' => ['color' => 'warning', 'icon' => 'download'],
            default => ['color' => 'neutral', 'icon' => 'activity'],
        };
    }
}
