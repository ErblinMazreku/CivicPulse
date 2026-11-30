<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrganizationStatusRequest;
use App\Models\AuditLog;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('reviewAny', Organization::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(OrganizationStatus::class)],
        ]);

        $organizations = Organization::query()
            ->select(['id', 'name', 'status', 'applicant_id', 'created_at'])
            ->with(['applicant:id,name,email', 'municipalities:id,name'])
            ->withCount([
                'memberships as active_members_count' => fn (Builder $query): Builder => $query
                    ->where('status', OrganizationMembershipStatus::Active->value),
            ])
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('contact_email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.organizations.index', [
            'organizations' => $organizations,
            'statuses' => OrganizationStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function show(Organization $organization): View
    {
        Gate::authorize('review', $organization);

        $organization->load([
            'applicant:id,name,email',
            'reviewedBy:id,name',
            'municipalities:id,name',
            'memberships.user:id,name,email,email_verified_at',
        ]);

        return view('admin.organizations.show', [
            'organization' => $organization,
            'statusOptions' => $organization->status->allowedTransitions(),
            'activityLogs' => $organization->activityLogs()
                ->with('actor:id,name')
                ->latest('created_at')
                ->latest('id')
                ->limit(20)
                ->get(),
        ]);
    }

    public function updateStatus(UpdateOrganizationStatusRequest $request, Organization $organization): RedirectResponse
    {
        $newStatus = OrganizationStatus::from($request->validated('status'));
        $updated = DB::transaction(function () use ($request, $organization, $newStatus): bool {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $previousStatus = $lockedOrganization->status;

            if ($previousStatus === $newStatus) {
                return false;
            }

            if (! in_array($newStatus, $previousStatus->allowedTransitions(), true)) {
                throw ValidationException::withMessages([
                    'status' => __('admin.organizations.status_transition_invalid'),
                ]);
            }

            $reviewedAt = now();
            $lockedOrganization->forceFill([
                'status' => $newStatus,
                'reviewed_by' => $request->user()->getAuthIdentifier(),
                'reviewed_at' => $reviewedAt,
            ])->save();

            $pendingMembershipStatus = match ($newStatus) {
                OrganizationStatus::Verified => OrganizationMembershipStatus::Active,
                OrganizationStatus::Rejected => OrganizationMembershipStatus::Rejected,
                default => null,
            };

            if ($pendingMembershipStatus !== null) {
                $lockedOrganization->memberships()
                    ->where('status', OrganizationMembershipStatus::Pending->value)
                    ->update([
                        'status' => $pendingMembershipStatus->value,
                        'reviewed_by' => $request->user()->getAuthIdentifier(),
                        'joined_at' => $newStatus === OrganizationStatus::Verified ? $reviewedAt : null,
                        'updated_at' => $reviewedAt,
                    ]);
            }

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'organization.status_changed',
                'target_type' => Organization::class,
                'target_id' => $lockedOrganization->getKey(),
                'changes' => [
                    'before' => ['status' => $previousStatus->value],
                    'after' => ['status' => $newStatus->value],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return true;
        });

        return to_route('admin.organizations.show', $organization)
            ->with('status', $updated
                ? __('admin.organizations.status_updated')
                : __('admin.organizations.status_unchanged'));
    }
}
