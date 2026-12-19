<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'category', 'title', 'message', 'link', 'is_read', 'read_at',
    ];

    protected $casts = ['is_read' => 'boolean', 'read_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeBadgeAttribute(): array
    {
        return match ($this->type) {
            'info' => ['color' => 'info', 'icon' => 'info'],
            'success' => ['color' => 'success', 'icon' => 'check-circle'],
            'warning' => ['color' => 'warning', 'icon' => 'alert-triangle'],
            'danger' => ['color' => 'danger', 'icon' => 'alert-octagon'],
            'approval' => ['color' => 'warning', 'icon' => 'clipboard-check'],
            'stock' => ['color' => 'danger', 'icon' => 'package-x'],
            default => ['color' => 'neutral', 'icon' => 'bell'],
        };
    }

    public function markAsRead(): bool
    {
        return $this->update(['is_read' => true, 'read_at' => now()]);
    }
}
