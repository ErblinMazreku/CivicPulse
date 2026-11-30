<?php

namespace App\Services;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\VolunteerProfileStatus;
use App\Enums\VolunteerTaskAssignmentStatus;
use App\Models\VolunteerProfile;
use App\Models\VolunteerTask;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class VolunteerMatchingService
{
    private const WEIGHTS = [
        'category' => 30,
        'distance' => 25,
        'availability' => 20,
        'skills' => 15,
        'workload' => 10,
    ];

    /**
     * @return Collection<int, array{
     *     profile: VolunteerProfile,
     *     score: float,
     *     breakdown: array{category: float, distance: float, availability: float, skills: float, workload: float}
     * }>
     */
    public function recommendations(VolunteerTask $task): Collection
    {
        $task->loadMissing([
            'campaign:id,organization_id,municipality_id,category',
            'skills:id,slug',
        ]);

        $profiles = VolunteerProfile::query()
            ->where('status', VolunteerProfileStatus::Verified)
            ->whereHas('user', function (Builder $query) use ($task): void {
                $query->where('is_active', true)
                    ->whereNotNull('email_verified_at')
                    ->whereHas('organizations', function (Builder $organizationQuery) use ($task): void {
                        $organizationQuery
                            ->where('organizations.id', $task->campaign->organization_id)
                            ->where('organization_memberships.role', OrganizationMembershipRole::Volunteer->value)
                            ->where('organization_memberships.status', OrganizationMembershipStatus::Active->value);
                    });
            })
            ->with([
                'user:id,name',
                'municipalities:id,name',
                'skills:id,slug',
                'availabilitySlots',
            ])
            ->withCount([
                'assignments as active_assignments_count' => fn (Builder $query): Builder => $query
                    ->whereIn('status', VolunteerTaskAssignmentStatus::workloadValues()),
            ])
            ->orderBy('user_id')
            ->get();

        $rankedProfiles = $profiles->map(function (VolunteerProfile $profile) use ($task): array {
            $breakdown = $this->scoreBreakdown($task, $profile);

            return [
                'profile' => $profile,
                'score' => $this->weightedScore($breakdown),
                'breakdown' => $breakdown,
            ];
        })->all();

        usort($rankedProfiles, function (array $left, array $right): int {
            $scoreOrder = $right['score'] <=> $left['score'];

            return $scoreOrder !== 0
                ? $scoreOrder
                : $left['profile']->getKey() <=> $right['profile']->getKey();
        });

        return collect($rankedProfiles);
    }

    /**
     * @return array{
     *     score: float,
     *     breakdown: array{category: float, distance: float, availability: float, skills: float, workload: float}
     * }
     */
    public function recommendationFor(VolunteerTask $task, VolunteerProfile $profile): array
    {
        $breakdown = $this->scoreBreakdown($task, $profile);

        return [
            'score' => $this->weightedScore($breakdown),
            'breakdown' => $breakdown,
        ];
    }

    /**
     * @return array{category: float, distance: float, availability: float, skills: float, workload: float}
     */
    public function scoreBreakdown(VolunteerTask $task, VolunteerProfile $profile): array
    {
        $task->loadMissing([
            'campaign:id,organization_id,municipality_id,category',
            'skills:id,slug',
        ]);
        $profile->loadMissing([
            'municipalities:id,name',
            'skills:id,slug',
            'availabilitySlots',
        ]);

        if (! array_key_exists('active_assignments_count', $profile->getAttributes())) {
            $profile->loadCount([
                'assignments as active_assignments_count' => fn (Builder $query): Builder => $query
                    ->whereIn('status', VolunteerTaskAssignmentStatus::workloadValues()),
            ]);
        }

        $categoryScore = in_array($task->campaign->category->value, $profile->service_categories ?? [], true)
            ? 100.0
            : 0.0;
        $distanceScore = $profile->municipalities->contains('id', $task->campaign->municipality_id)
            ? 100.0
            : 0.0;
        $availabilityScore = $this->availabilityScore($task, $profile);
        $requiredSkillIds = $task->skills->modelKeys();
        $matchedSkillCount = $profile->skills->whereIn('id', $requiredSkillIds)->count();
        $skillScore = $requiredSkillIds === []
            ? 100.0
            : round($matchedSkillCount / count($requiredSkillIds) * 100, 1);
        $workloadScore = max(0.0, 100.0 - 20 * (int) $profile->active_assignments_count);

        return [
            'category' => $categoryScore,
            'distance' => $distanceScore,
            'availability' => $availabilityScore,
            'skills' => $skillScore,
            'workload' => $workloadScore,
        ];
    }

    private function availabilityScore(VolunteerTask $task, VolunteerProfile $profile): float
    {
        $localStart = $task->starts_at->copy()->setTimezone(VolunteerTask::TIMEZONE);
        $localEnd = $task->ends_at->copy()->setTimezone(VolunteerTask::TIMEZONE);

        if (! $localStart->isSameDay($localEnd)) {
            return 0.0;
        }

        $slot = $profile->availabilitySlots->firstWhere('day_of_week', $localStart->isoWeekday());

        if ($slot === null) {
            return 0.0;
        }

        $availableFrom = substr((string) $slot->start_time, 0, 5);
        $availableUntil = substr((string) $slot->end_time, 0, 5);

        return $availableFrom <= $localStart->format('H:i')
            && $availableUntil >= $localEnd->format('H:i')
            ? 100.0
            : 0.0;
    }

    /**
     * @param  array{category: float, distance: float, availability: float, skills: float, workload: float}  $breakdown
     */
    private function weightedScore(array $breakdown): float
    {
        $score = 0.0;

        foreach (self::WEIGHTS as $criterion => $weight) {
            $score += $breakdown[$criterion] * $weight / 100;
        }

        return round($score, 1);
    }
}
