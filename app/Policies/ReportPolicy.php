<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }

    public function update(User $user, Report $report): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }

    public function updateMunicipalityStatus(User $user, Report $report): bool
    {
        return $user->hasRole(UserRole::MunicipalityAdmin)
            && $user->municipality_id !== null
            && (int) $user->municipality_id === (int) $report->municipality_id;
    }
}
