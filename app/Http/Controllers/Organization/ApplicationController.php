<?php

namespace App\Http\Controllers\Organization;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrganizationApplicationRequest;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        Gate::authorize('viewAny', Organization::class);

        $organizations = Organization::query()
            ->where(function (Builder $query) use ($user): void {
                $query->whereHas('memberships', fn (Builder $memberships): Builder => $memberships
                    ->where('user_id', $user->getKey())
                    ->where('status', OrganizationMembershipStatus::Active->value))
                    ->orWhere(function (Builder $applicantQuery) use ($user): void {
                        $applicantQuery->where('applicant_id', $user->getKey())
                            ->whereIn('status', [
                                OrganizationStatus::Pending->value,
                                OrganizationStatus::Rejected->value,
                            ]);
                    });
            })
            ->with([
                'municipalities:id,name',
                'memberships' => fn (HasMany $query): HasMany => $query
                    ->where('user_id', $user->getKey())
                    ->where('status', OrganizationMembershipStatus::Active->value),
            ])
            ->withCount([
                'memberships as active_members_count' => fn (Builder $query): Builder => $query
                    ->where('status', OrganizationMembershipStatus::Active->value),
            ])
            ->latest('created_at')
            ->latest('id')
            ->paginate(12);

        return view('organizations.index', ['organizations' => $organizations]);
    }

    public function create(): View
    {
        Gate::authorize('create', Organization::class);

        return view('organizations.apply', [
            'municipalities' => Municipality::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreOrganizationApplicationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = $request->user()->getAuthIdentifier();

        $organization = DB::transaction(function () use ($request, $validated, $userId): Organization {
            $organization = Organization::query()->create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'contact_email' => $validated['contact_email'],
                'contact_phone' => $validated['contact_phone'] ?? null,
                'website' => $validated['website'] ?? null,
                'status' => OrganizationStatus::Pending,
                'applicant_id' => $userId,
            ]);

            $organization->municipalities()->sync($validated['municipality_ids']);
            $organization->memberships()->create([
                'user_id' => $userId,
                'role' => OrganizationMembershipRole::Admin,
                'status' => OrganizationMembershipStatus::Pending,
                'added_by' => $userId,
            ]);

            AuditLog::query()->create([
                'actor_id' => $userId,
                'action' => 'organization.created',
                'target_type' => Organization::class,
                'target_id' => $organization->getKey(),
                'changes' => [
                    'before' => [],
                    'after' => [
                        'name' => $organization->name,
                        'status' => OrganizationStatus::Pending->value,
                        'municipality_ids' => array_map('intval', $validated['municipality_ids']),
                    ],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $organization;
        });

        return to_route('organizations.index')
            ->with('status', __('organizations.application.submitted', ['name' => $organization->name]));
    }
}
