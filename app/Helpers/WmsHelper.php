<?php

namespace App\Helpers;

class WmsHelper
{
    public static function canSeeValues(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        $allowedRoles = ['administrator', 'direktur', 'manager', 'purchasing', 'auditor'];
        return $user->roles->whereIn('name', $allowedRoles)->isNotEmpty();
    }

    public static function rp(?float $value): string
    {
        if (!self::canSeeValues()) return '—';
        return 'Rp ' . number_format($value ?? 0, 0, ',', '.');
    }
}
