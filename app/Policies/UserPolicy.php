<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }

    public function view(User $user, User $model): bool
    {
        return $user->is($model) || $user->hasRole(UserRole::SuperAdmin);
    }

    public function update(User $user, User $model): bool
    {
        return $user->is($model) || $user->hasRole(UserRole::SuperAdmin);
    }

    public function changeRole(User $user, User $model): bool
    {
        return $user->hasRole(UserRole::SuperAdmin)
            && ! $user->is($model)
            && ! $this->isLastActiveSuperAdmin($model);
    }

    public function suspend(User $user, User $model): bool
    {
        return $user->hasRole(UserRole::SuperAdmin)
            && ! $user->is($model)
            && ! $this->isLastActiveSuperAdmin($model);
    }

    public function reactivate(User $user, User $model): bool
    {
        return $user->hasRole(UserRole::SuperAdmin)
            && ! $user->is($model);
    }

    private function isLastActiveSuperAdmin(User $model): bool
    {
        return $model->hasRole(UserRole::SuperAdmin)
            && $model->is_active
            && User::query()
                ->where('role', UserRole::SuperAdmin->value)
                ->where('is_active', true)
                ->count() <= 1;
    }
}
