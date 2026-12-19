<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name', 'username', 'email', 'employee_id', 'phone', 'avatar',
        'position', 'department', 'warehouse_id', 'password',
        'is_active', 'last_login_at', 'last_login_ip',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function unreadNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class)->where('is_read', false);
    }

    /** Initials untuk avatar */
    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        $ini = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $ini .= mb_substr($p, 0, 1);
        }
        return mb_strtoupper($ini);
    }

    /** Role utama untuk tampilan */
    public function getPrimaryRoleNameAttribute(): string
    {
        return $this->roles->first()?->name ?? 'Tanpa Role';
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->roles->first()?->label ?? 'Tanpa Role';
    }
}
