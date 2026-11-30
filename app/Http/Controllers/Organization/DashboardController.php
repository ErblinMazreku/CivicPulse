<?php

namespace App\Http\Controllers\Organization;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\VolunteerProfileStatus;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function show(Organization $organization): View
    {
        Gate::authorize('manage', $organization);

        $organization->load('municipalities:id,name');
        $organization->loadCount([
            'memberships as active_members_count' => fn (Builder $query): Builder => $query
                ->where('status', OrganizationMembershipStatus::Active->value),
            'memberships as active_volunteers_count' => fn (Builder $query): Builder => $query
                ->where('status', OrganizationMembershipStatus::Active->value)
                ->where('role', OrganizationMembershipRole::Volunteer->value)
                ->whereHas('user', fn (Builder $users): Builder => $users
                    ->where('is_active', true)
                    ->whereNotNull('email_verified_at')
                    ->whereHas('volunteerProfile', fn (Builder $profiles): Builder => $profiles
                        ->where('status', VolunteerProfileStatus::Verified->value))),
            'memberships as pending_members_count' => fn (Builder $query): Builder => $query
                ->where('status', OrganizationMembershipStatus::Pending->value),
        ]);

        return view('organizations.dashboard', [
            'organization' => $organization,
            'activityLogs' => $organization->activityLogs()
                ->with('actor:id,name')
                ->latest('created_at')
                ->latest('id')
                ->limit(10)
                ->get(),
        ]);
    }
}
