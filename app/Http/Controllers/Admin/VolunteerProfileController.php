<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VolunteerProfileStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateVolunteerProfileStatusRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\VolunteerProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VolunteerProfileController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('reviewAny', VolunteerProfile::class);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(VolunteerProfileStatus::class)],
        ]);

        $profiles = VolunteerProfile::query()
            ->select(['id', 'user_id', 'status', 'created_at'])
            ->with(['user:id,name,email,is_active,email_verified_at'])
            ->withCount([
                'municipalities as service_areas_count',
                'skills as skills_count',
            ])
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->whereHas('user', function (Builder $userQuery) use ($search): void {
                    $userQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.volunteers.index', [
            'profiles' => $profiles,
            'statuses' => VolunteerProfileStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function show(VolunteerProfile $volunteerProfile): View
    {
        Gate::authorize('review', $volunteerProfile);

        $volunteerProfile->load([
            'user:id,name,email,email_verified_at,is_active',
            'reviewedBy:id,name',
            'municipalities:id,name',
            'skills:id,slug,is_active',
            'availabilitySlots' => fn (HasMany $query): HasMany => $query->orderBy('day_of_week'),
        ]);

        return view('admin.volunteers.show', [
            'profile' => $volunteerProfile,
            'statusOptions' => $volunteerProfile->status->allowedTransitions(),
            'activityLogs' => $volunteerProfile->activityLogs()
                ->with('actor:id,name')
                ->latest('created_at')
                ->latest('id')
                ->limit(20)
                ->get(),
            'days' => [
                1 => __('volunteer.days.monday'),
                2 => __('volunteer.days.tuesday'),
                3 => __('volunteer.days.wednesday'),
                4 => __('volunteer.days.thursday'),
                5 => __('volunteer.days.friday'),
                6 => __('volunteer.days.saturday'),
                7 => __('volunteer.days.sunday'),
            ],
        ]);
    }

    public function updateStatus(
        UpdateVolunteerProfileStatusRequest $request,
        VolunteerProfile $volunteerProfile,
    ): RedirectResponse {
        $newStatus = VolunteerProfileStatus::from($request->validated('status'));
        $updated = DB::transaction(function () use ($request, $volunteerProfile, $newStatus): bool {
            User::query()
                ->whereKey($volunteerProfile->user_id)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedProfile = VolunteerProfile::query()
                ->whereKey($volunteerProfile->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $previousStatus = $lockedProfile->status;

            if ($previousStatus === $newStatus) {
                return false;
            }

            if (! in_array($newStatus, $previousStatus->allowedTransitions(), true)) {
                throw ValidationException::withMessages([
                    'status' => __('volunteer.admin.status_transition_invalid'),
                ]);
            }

            if ($newStatus === VolunteerProfileStatus::Verified) {
                $user = User::query()->whereKey($lockedProfile->user_id)->firstOrFail();

                if (! $user->is_active || ! $user->hasVerifiedEmail()) {
                    throw ValidationException::withMessages([
                        'status' => __('volunteer.admin.user_must_be_active_and_verified'),
                    ]);
                }
            }

            $reviewedAt = now();
            $lockedProfile->forceFill([
                'status' => $newStatus,
                'reviewed_by' => $request->user()->getAuthIdentifier(),
                'reviewed_at' => $reviewedAt,
            ])->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->getAuthIdentifier(),
                'action' => 'volunteer.status_changed',
                'target_type' => VolunteerProfile::class,
                'target_id' => $lockedProfile->getKey(),
                'changes' => [
                    'before' => ['status' => $previousStatus->value],
                    'after' => ['status' => $newStatus->value],
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return true;
        });

        return to_route('admin.volunteers.show', $volunteerProfile)
            ->with('status', $updated
                ? __('volunteer.admin.status_updated')
                : __('volunteer.admin.status_unchanged'));
    }
}
