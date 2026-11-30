<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrganizationProfileRequest;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ProfileController extends Controller
{
    public function edit(Organization $organization): View
    {
        Gate::authorize('update', $organization);
        $organization->load('municipalities:id,name');

        return view('organizations.profile.edit', [
            'organization' => $organization,
            'municipalities' => Municipality::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateOrganizationProfileRequest $request, Organization $organization): RedirectResponse
    {
        $validated = $request->validated();
        $updated = DB::transaction(function () use ($request, $organization, $validated): bool {
            $lockedOrganization = Organization::query()
                ->whereKey($organization->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('update', $lockedOrganization);

            $profile = [
                'name' => $validated['name'],
                'description' => $validated['description'],
                'contact_email' => $validated['contact_email'],
                'contact_phone' => $validated['contact_phone'] ?? null,
                'website' => $validated['website'] ?? null,
            ];
            $before = [];
            $after = [];

            foreach ($profile as $key => $value) {
                $previousValue = $lockedOrganization->getAttribute($key);

                if ($previousValue !== $value) {
                    $before[$key] = $previousValue;
                    $after[$key] = $value;
                }
            }

            $previousMunicipalityIds = $lockedOrganization->municipalities()
                ->pluck('municipalities.id')
                ->map(static fn (int|string $id): int => (int) $id)
                ->sort()
                ->values()
                ->all();
            $newMunicipalityIds = collect($validated['municipality_ids'])
                ->map(static fn (int|string $id): int => (int) $id)
                ->sort()
                ->values()
                ->all();

            if ($previousMunicipalityIds !== $newMunicipalityIds) {
                $before['municipality_ids'] = $previousMunicipalityIds;
                $after['municipality_ids'] = $newMunicipalityIds;
            }

            if ($before === []) {
                return false;
            }

            $lockedOrganization->forceFill($profile)->save();
            $lockedOrganization->municipalities()->sync($newMunicipalityIds);

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'organization.profile_updated',
                'target_type' => Organization::class,
                'target_id' => $lockedOrganization->getKey(),
                'changes' => ['before' => $before, 'after' => $after],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return true;
        });

        return back()->with('status', $updated
            ? __('organizations.profile.updated')
            : __('organizations.profile.unchanged'));
    }
}
