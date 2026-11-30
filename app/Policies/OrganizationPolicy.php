<?php

namespace App\Policies;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrganizationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->is_active;
    }

    public function view(User $user, Organization $organization): bool
    {
        return $user->hasRole(UserRole::SuperAdmin)
            || (
                (int) $organization->applicant_id === (int) $user->getKey()
                && in_array($organization->status, [OrganizationStatus::Pending, OrganizationStatus::Rejected], true)
            )
            || $organization->memberships()
                ->where('user_id', $user->getKey())
                ->where('status', OrganizationMembershipStatus::Active->value)
                ->exists();
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->hasVerifiedEmail();
    }

    public function update(User $user, Organization $organization): Response
    {
        return $this->hasActiveAdminAccess($user, $organization)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function manageMembers(User $user, Organization $organization): Response
    {
        return $this->hasActiveAdminAccess($user, $organization)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function manage(User $user, Organization $organization): Response
    {
        return $this->hasActiveAdminAccess($user, $organization)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function reviewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin);
    }

    public function review(User $user, Organization $organization): Response
    {
        return $user->hasRole(UserRole::SuperAdmin)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    private function hasActiveAdminAccess(User $user, Organization $organization): bool
    {
        if ($user->hasRole(UserRole::SuperAdmin)) {
            return true;
        }

        return $organization->status === OrganizationStatus::Verified
            && $organization->memberships()
                ->where('user_id', $user->getKey())
                ->where('role', OrganizationMembershipRole::Admin->value)
                ->where('status', OrganizationMembershipStatus::Active->value)
                ->exists();
    }
}
