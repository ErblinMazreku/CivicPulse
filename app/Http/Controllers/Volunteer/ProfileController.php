<?php

namespace App\Http\Controllers\Volunteer;

use App\Enums\VolunteerCategory;
use App\Enums\VolunteerProfileStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitVolunteerProfileRequest;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\User;
use App\Models\VolunteerProfile;
use App\Models\VolunteerSkill;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->volunteerProfile()
            ->with([
                'municipalities:id,name',
                'skills:id,slug',
                'availabilitySlots',
            ])
            ->first();

        if ($profile !== null) {
            Gate::authorize('view', $profile);
        }

        return view('volunteer.profile', [
            'profile' => $profile,
            'skills' => VolunteerSkill::query()->where('is_active', true)->orderBy('slug')->get(['id', 'slug']),
            'municipalities' => Municipality::query()->orderBy('name')->get(['id', 'name']),
            'days' => [
                1 => __('volunteer.days.monday'),
                2 => __('volunteer.days.tuesday'),
                3 => __('volunteer.days.wednesday'),
                4 => __('volunteer.days.thursday'),
                5 => __('volunteer.days.friday'),
                6 => __('volunteer.days.saturday'),
                7 => __('volunteer.days.sunday'),
            ],
            'categories' => VolunteerCategory::cases(),
        ]);
    }

    public function store(SubmitVolunteerProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = (int) $request->user()->getKey();
        $municipalityIds = $this->sortedIds($validated['municipality_ids']);
        $skillIds = $this->sortedIds($validated['skill_ids'] ?? []);
        $customSkills = $this->customSkills($validated['custom_skills'] ?? null);
        $serviceCategories = $this->sortedValues($validated['service_categories']);
        $availability = $this->availabilitySlots($validated['availability']);

        $profile = DB::transaction(function () use (
            $request,
            $userId,
            $validated,
            $municipalityIds,
            $skillIds,
            $customSkills,
            $serviceCategories,
            $availability,
        ): VolunteerProfile {
            User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();
            Gate::authorize('create', VolunteerProfile::class);

            $profile = VolunteerProfile::query()->create([
                'user_id' => $userId,
                'bio' => $validated['bio'] ?? null,
                'contact_phone' => $validated['contact_phone'] ?? null,
                'custom_skills' => $customSkills,
                'service_categories' => $serviceCategories,
                'status' => VolunteerProfileStatus::Pending,
            ]);
            $profile->municipalities()->sync($municipalityIds);
            $profile->skills()->sync($skillIds);
            $profile->availabilitySlots()->createMany($availability);

            $this->recordAudit($request, $profile, 'volunteer.profile_created', [
                'before' => [],
                'after' => [
                    'status' => VolunteerProfileStatus::Pending->value,
                    'municipality_ids' => $municipalityIds,
                    'skill_ids' => $skillIds,
                    'service_categories' => $serviceCategories,
                ],
            ]);

            return $profile;
        });

        return to_route('volunteer.profile')
            ->with('status', __('volunteer.profile.submitted'));
    }

    public function update(SubmitVolunteerProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = (int) $request->user()->getKey();
        $municipalityIds = $this->sortedIds($validated['municipality_ids']);
        $skillIds = $this->sortedIds($validated['skill_ids'] ?? []);
        $customSkills = $this->customSkills($validated['custom_skills'] ?? null);
        $serviceCategories = $this->sortedValues($validated['service_categories']);
        $availability = $this->availabilitySlots($validated['availability']);

        $updated = DB::transaction(function () use (
            $request,
            $userId,
            $validated,
            $municipalityIds,
            $skillIds,
            $customSkills,
            $serviceCategories,
            $availability,
        ): bool {
            $profile = VolunteerProfile::query()
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('update', $profile);

            $before = [
                'bio' => $profile->bio,
                'contact_phone' => $profile->contact_phone,
                'custom_skills' => $profile->custom_skills ?? [],
                'service_categories' => $this->sortedValues($profile->service_categories ?? []),
                'municipality_ids' => $this->sortedIds($profile->municipalities()->pluck('municipalities.id')->all()),
                'skill_ids' => $this->sortedIds($profile->skills()->pluck('volunteer_skills.id')->all()),
                'availability' => $profile->availabilitySlots()
                    ->orderBy('day_of_week')
                    ->get(['day_of_week', 'start_time', 'end_time'])
                    ->map(fn ($slot): array => [
                        'day_of_week' => (int) $slot->day_of_week,
                        'start_time' => substr((string) $slot->start_time, 0, 5),
                        'end_time' => substr((string) $slot->end_time, 0, 5),
                    ])
                    ->all(),
            ];
            $after = [
                'bio' => $validated['bio'] ?? null,
                'contact_phone' => $validated['contact_phone'] ?? null,
                'custom_skills' => $customSkills,
                'service_categories' => $serviceCategories,
                'municipality_ids' => $municipalityIds,
                'skill_ids' => $skillIds,
                'availability' => $availability,
            ];
            $changedFields = collect(array_keys($before))
                ->filter(fn (string $field): bool => $before[$field] !== $after[$field])
                ->values()
                ->all();

            if ($changedFields === []) {
                return false;
            }

            $previousStatus = $profile->status;
            $profile->forceFill([
                'bio' => $after['bio'],
                'contact_phone' => $after['contact_phone'],
                'custom_skills' => $customSkills,
                'service_categories' => $serviceCategories,
                'status' => VolunteerProfileStatus::Pending,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ])->save();
            $profile->municipalities()->sync($municipalityIds);
            $profile->skills()->sync($skillIds);
            $profile->availabilitySlots()->delete();
            $profile->availabilitySlots()->createMany($availability);

            $this->recordAudit($request, $profile, 'volunteer.profile_updated', [
                'before' => [
                    'status' => $previousStatus->value,
                    'changed_fields' => $changedFields,
                ],
                'after' => [
                    'status' => VolunteerProfileStatus::Pending->value,
                    'changed_fields' => $changedFields,
                ],
            ]);

            return true;
        });

        return to_route('volunteer.profile')
            ->with('status', $updated
                ? __('volunteer.profile.updated')
                : __('volunteer.profile.unchanged'));
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return list<int>
     */
    private function sortedIds(array $ids): array
    {
        $ids = array_map('intval', $ids);
        sort($ids);

        return array_values($ids);
    }

    /**
     * @param  array<int, string>  $values
     * @return list<string>
     */
    private function sortedValues(array $values): array
    {
        $values = array_values(array_unique($values));
        sort($values);

        return $values;
    }

    /**
     * @return list<string>
     */
    private function customSkills(?string $input): array
    {
        if ($input === null || trim($input) === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/[\r\n,]+/u', $input) ?: []),
            fn (string $skill): bool => $skill !== '',
        ));
    }

    /**
     * @param  array<int|string, array{day_of_week: int|string, start_time: ?string, end_time: ?string}>  $availability
     * @return list<array{day_of_week: int, start_time: string, end_time: string}>
     */
    private function availabilitySlots(array $availability): array
    {
        return collect($availability)
            ->filter(fn (array $slot): bool => filled($slot['start_time'] ?? null) && filled($slot['end_time'] ?? null))
            ->map(fn (array $slot): array => [
                'day_of_week' => (int) $slot['day_of_week'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
            ])
            ->sortBy('day_of_week')
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function recordAudit(
        Request $request,
        VolunteerProfile $profile,
        string $action,
        array $changes,
    ): void {
        AuditLog::query()->create([
            'actor_id' => $request->user()->getAuthIdentifier(),
            'action' => $action,
            'target_type' => VolunteerProfile::class,
            'target_id' => $profile->getKey(),
            'changes' => $changes,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
