<?php

namespace App\Services;

use App\Models\User;

class PermissionService
{
    public function canDeleteAbsence(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function canManageAbsence(User $user): bool
    {
        return in_array($user->role, ['admin', 'guru']);
    }

    public function getRedirectRoute(User $user): string
    {
        return match ($user->role) {
            'admin' => 'admin.absences.index',
            'guru' => 'guru.absences.index',
            default => 'login'
        };
    }
}
