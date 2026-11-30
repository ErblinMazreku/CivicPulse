<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\VolunteerProfileStatus;
use App\Models\User;
use App\Models\VolunteerProfile;

class VolunteerProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }

    public function view(User $user, VolunteerProfile $volunteerProfile): bool
    {
        return $user->hasRole(UserRole::SuperAdmin)
            || (int) $volunteerProfile->user_id === (int) $user->getKey();
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && $user->hasVerifiedEmail()
            && ! $user->volunteerProfile()->exists();
    }

    public function update(User $user, VolunteerProfile $volunteerProfile): bool
    {
        return (int) $volunteerProfile->user_id === (int) $user->getKey()
            && $volunteerProfile->status !== VolunteerProfileStatus::Suspended;
    }

    public function reviewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }

    public function review(User $user, VolunteerProfile $volunteerProfile): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }
}
