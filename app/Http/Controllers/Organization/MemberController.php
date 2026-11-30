<?php

namespace App\Http\Controllers\Organization;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\VolunteerProfileStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrganizationMembershipRequest;
use App\Http\Requests\UpdateOrganizationMembershipRequest;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function index(Organization $organization): View
    {
        Gate::authorize('manageMembers', $organization);

        return view('organizations.members.index', [
            'organization' => $organization,
            'memberships' => $organization->memberships()
                ->with('user:id,name,email,email_verified_at')
                ->latest('created_at')
                ->latest('id')
                ->paginate(20),
            'roles' => OrganizationMembershipRole::cases(),
            'statuses' => [
                OrganizationMembershipStatus::Active,
                OrganizationMembershipStatus::Suspended,
                OrganizationMembershipStatus::Removed,
            ],
        ]);
    }

    public function store(StoreOrganizationMembershipRequest $request, Organization $organization): RedirectResponse
    {
        $validated = $request->validated();
        $user = User::query()->where('email', $validated['email'])->firstOrFail();

        if (! $user->is_active || ! $user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => __('organizations.validation.member_must_be_active_and_verified'),
            ]);
        }

        DB::transaction(function () use ($request, $organization, $user, $validated): void {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manageMembers', $lockedOrganization);

            if ($validated['role'] === OrganizationMembershipRole::Volunteer->value) {
                $this->ensureVerifiedVolunteer($user);
            }

            $membership = $lockedOrganization->memberships()
                ->where('user_id', $user->getKey())
                ->lockForUpdate()
                ->first();

            if ($membership?->status === OrganizationMembershipStatus::Active) {
                throw ValidationException::withMessages([
                    'email' => __('organizations.validation.member_already_active'),
                ]);
            }

            $action = $membership === null ? 'organization.member_added' : 'organization.member_updated';
            $previous = $membership === null
                ? []
                : [
                    'role' => $membership->role->value,
                    'status' => $membership->status->value,
                ];

            if ($membership === null) {
                $membership = $lockedOrganization->memberships()->make();
                $membership->user_id = $user->getKey();
            }

            $membership->forceFill([
                'role' => OrganizationMembershipRole::from($validated['role']),
                'status' => OrganizationMembershipStatus::Active,
                'added_by' => $request->user()->getAuthIdentifier(),
                'reviewed_by' => $request->user()->getAuthIdentifier(),
                'joined_at' => $membership->joined_at ?? now(),
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => $action,
                'target_type' => Organization::class,
                'target_id' => $lockedOrganization->getKey(),
                'changes' => [
                    'before' => $previous,
                    'after' => [
                        'user_id' => $user->getKey(),
                        'role' => $membership->role->value,
                        'status' => $membership->status->value,
                    ],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return to_route('organizations.members.index', $organization)
            ->with('status', __('organizations.members.member_added'));
    }

    public function update(
        UpdateOrganizationMembershipRequest $request,
        Organization $organization,
        OrganizationMembership $membership,
    ): RedirectResponse {
        $validated = $request->validated();
        $updated = DB::transaction(function () use ($request, $organization, $membership, $validated): bool {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('manageMembers', $lockedOrganization);

            $lockedMembership = $lockedOrganization->memberships()
                ->whereKey($membership->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $newRole = OrganizationMembershipRole::from($validated['role']);
            $newStatus = OrganizationMembershipStatus::from($validated['status']);

            if ($lockedMembership->role === $newRole && $lockedMembership->status === $newStatus) {
                return false;
            }

            if ($newRole === OrganizationMembershipRole::Volunteer && $newStatus === OrganizationMembershipStatus::Active) {
                $memberUser = User::query()->whereKey($lockedMembership->user_id)->lockForUpdate()->firstOrFail();
                $this->ensureVerifiedVolunteer($memberUser);
            }

            if (
                $lockedMembership->role === OrganizationMembershipRole::Admin
                && $lockedMembership->status === OrganizationMembershipStatus::Active
                && ($newRole !== OrganizationMembershipRole::Admin || $newStatus !== OrganizationMembershipStatus::Active)
            ) {
                $activeAdminCount = $lockedOrganization->memberships()
                    ->where('role', OrganizationMembershipRole::Admin->value)
                    ->where('status', OrganizationMembershipStatus::Active->value)
                    ->count();

                if ($activeAdminCount <= 1) {
                    throw ValidationException::withMessages([
                        'status' => __('organizations.validation.last_admin_required'),
                    ]);
                }
            }

            $before = [
                'user_id' => $lockedMembership->user_id,
                'role' => $lockedMembership->role->value,
                'status' => $lockedMembership->status->value,
            ];
            $lockedMembership->forceFill([
                'role' => $newRole,
                'status' => $newStatus,
                'reviewed_by' => $request->user()->getAuthIdentifier(),
                'joined_at' => $newStatus === OrganizationMembershipStatus::Active
                    ? ($lockedMembership->joined_at ?? now())
                    : $lockedMembership->joined_at,
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'organization.member_updated',
                'target_type' => Organization::class,
                'target_id' => $lockedOrganization->getKey(),
                'changes' => [
                    'before' => $before,
                    'after' => [
                        'user_id' => $lockedMembership->user_id,
                        'role' => $lockedMembership->role->value,
                        'status' => $lockedMembership->status->value,
                    ],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return true;
        });

        return to_route('organizations.members.index', $organization)
            ->with('status', $updated
                ? __('organizations.members.member_updated')
                : __('organizations.members.unchanged'));
    }

    private function ensureVerifiedVolunteer(User $user): void
    {
        if (! $user->is_active || ! $user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'role' => __('organizations.validation.member_must_be_active_and_verified'),
            ]);
        }

        $profile = $user->volunteerProfile()->lockForUpdate()->first();

        if ($profile?->status !== VolunteerProfileStatus::Verified) {
            throw ValidationException::withMessages([
                'role' => __('organizations.validation.verified_volunteer_profile_required'),
            ]);
        }
    }
}
