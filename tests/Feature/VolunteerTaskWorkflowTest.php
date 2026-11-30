<?php

namespace Tests\Feature;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Enums\VolunteerCategory;
use App\Enums\VolunteerHoursSubmissionStatus;
use App\Enums\VolunteerProfileStatus;
use App\Enums\VolunteerTaskAssignmentStatus;
use App\Models\Campaign;
use App\Models\Municipality;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use App\Models\VolunteerHoursSubmission;
use App\Models\VolunteerProfile;
use App\Models\VolunteerSkill;
use App\Models\VolunteerTask;
use App\Models\VolunteerTaskAssignment;
use Carbon\CarbonImmutable;
use Database\Seeders\VolunteerSkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class VolunteerTaskWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_recommendations_show_the_weighted_breakdown_using_municipality_as_distance_proxy(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        [$organization, $admin, $municipality, $campaign] = $this->createVerifiedCampaign();
        $otherMunicipality = Municipality::factory()->create();
        $taskStart = CarbonImmutable::now(VolunteerTask::TIMEZONE)->addDays(4)->setTime(13, 0);
        $task = VolunteerTask::factory()->for($campaign)->create([
            'starts_at' => $taskStart->utc(),
            'ends_at' => $taskStart->setTime(16, 0)->utc(),
        ]);
        $skills = VolunteerSkill::query()->whereIn('slug', ['park_cleanup', 'first_aid'])->get()->keyBy('slug');
        $task->skills()->sync([$skills['park_cleanup']->getKey(), $skills['first_aid']->getKey()]);
        [$volunteer, $profile] = $this->addVolunteerMember(
            $organization,
            $otherMunicipality,
            ['community_support'],
            [$skills['first_aid']->getKey()],
            $taskStart->isoWeekday(),
            '09:00',
            '12:00',
        );
        $otherTask = VolunteerTask::factory()->for($campaign)->create();
        VolunteerTaskAssignment::factory()->create([
            'volunteer_task_id' => $otherTask->getKey(),
            'volunteer_profile_id' => $profile->getKey(),
            'assigned_by' => $admin->getKey(),
            'status' => VolunteerTaskAssignmentStatus::Pending,
        ]);

        $this->actingAs($admin)
            ->get(route('organizations.campaigns.tasks.show', [$organization, $campaign, $task]))
            ->assertOk()
            ->assertViewHas('recommendations', function (Collection $recommendations) use ($profile): bool {
                $candidate = $recommendations->first(
                    fn (array $recommendation): bool => $recommendation['profile']->is($profile),
                );

                return $candidate !== null
                    && $candidate['score'] === 15.5
                    && $candidate['breakdown'] === [
                        'category' => 0.0,
                        'distance' => 0.0,
                        'availability' => 0.0,
                        'skills' => 50.0,
                        'workload' => 80.0,
                    ];
            });

        $this->assertDatabaseMissing('volunteer_task_assignments', [
            'volunteer_task_id' => $task->getKey(),
        ]);
        $this->assertInstanceOf(User::class, $volunteer);
    }

    public function test_organization_can_assign_manually_and_approve_resubmitted_volunteer_hours(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        [$organization, $admin, $municipality, $campaign] = $this->createVerifiedCampaign();
        $startsAt = CarbonImmutable::now(VolunteerTask::TIMEZONE)->addDays(2)->setTime(9, 0);
        $endsAt = $startsAt->setTime(12, 0);
        $task = VolunteerTask::factory()->for($campaign)->create([
            'starts_at' => $startsAt->utc(),
            'ends_at' => $endsAt->utc(),
            'capacity' => 1,
        ]);
        [$volunteer, $profile] = $this->addVolunteerMember(
            $organization,
            $municipality,
            [VolunteerCategory::CommunityCleanup->value],
            [],
            $startsAt->isoWeekday(),
        );
        [, $secondProfile] = $this->addVolunteerMember(
            $organization,
            $municipality,
            [VolunteerCategory::CommunityCleanup->value],
            [],
            $startsAt->isoWeekday(),
        );

        $this->actingAs($admin)
            ->post(route('organizations.campaigns.tasks.assignments.store', [$organization, $campaign, $task]), [
                'volunteer_profile_id' => $profile->getKey(),
            ])
            ->assertRedirectToRoute('organizations.campaigns.tasks.show', [$organization, $campaign, $task]);

        $assignment = VolunteerTaskAssignment::query()
            ->where('volunteer_task_id', $task->getKey())
            ->where('volunteer_profile_id', $profile->getKey())
            ->sole();
        $this->assertSame(VolunteerTaskAssignmentStatus::Pending, $assignment->status);
        $this->assertSame('100.0', $assignment->recommendation_score);

        $this->post(route('organizations.campaigns.tasks.assignments.store', [$organization, $campaign, $task]), [
            'volunteer_profile_id' => $secondProfile->getKey(),
        ])->assertSessionHasErrors([
            'volunteer_profile_id' => __('volunteer.task_management.capacity_reached'),
        ]);

        $this->actingAs($volunteer)
            ->get(route('volunteer.assignments.index'))
            ->assertOk()
            ->assertSee($task->title)
            ->assertSee(__('volunteer.tasks.accept'));

        $this->patch(route('volunteer.assignments.response', $assignment), [
            'response' => VolunteerTaskAssignmentStatus::Accepted->value,
        ])->assertRedirectToRoute('volunteer.assignments.index');

        $this->assertSame(VolunteerTaskAssignmentStatus::Accepted, $assignment->fresh()->status);
        $this->travelTo($endsAt->utc()->addMinute());

        $this->post(route('volunteer.assignments.hours', $assignment), [
            'hours' => 4,
            'notes' => 'Work completed.',
        ])->assertSessionHasErrors([
            'hours' => __('volunteer.hours.validation.exceeds_task_duration'),
        ]);
        $this->assertDatabaseCount('volunteer_hours_submissions', 0);

        $this->post(route('volunteer.assignments.hours', $assignment), [
            'hours' => 2.5,
            'notes' => 'Collected litter and cleaned the park entrance.',
        ])->assertRedirectToRoute('volunteer.assignments.index');

        $this->assertSame(VolunteerTaskAssignmentStatus::HoursSubmitted, $assignment->fresh()->status);
        $submission = VolunteerHoursSubmission::query()->sole();
        $this->assertSame(VolunteerHoursSubmissionStatus::Pending, $submission->status);

        $this->actingAs($admin)
            ->patch(route('organizations.campaigns.tasks.assignments.hours.review', [$organization, $campaign, $task, $assignment]), [
                'decision' => VolunteerHoursSubmissionStatus::Rejected->value,
            ])
            ->assertRedirectToRoute('organizations.campaigns.tasks.show', [$organization, $campaign, $task]);

        $this->assertSame(VolunteerTaskAssignmentStatus::Accepted, $assignment->fresh()->status);
        $this->assertSame(VolunteerHoursSubmissionStatus::Rejected, $submission->fresh()->status);

        $this->actingAs($volunteer)
            ->post(route('volunteer.assignments.hours', $assignment), [
                'hours' => 2.5,
                'notes' => 'Updated report.',
            ])
            ->assertRedirectToRoute('volunteer.assignments.index');
        $this->assertDatabaseCount('volunteer_hours_submissions', 1);

        $this->actingAs($admin)
            ->patch(route('organizations.campaigns.tasks.assignments.hours.review', [$organization, $campaign, $task, $assignment]), [
                'decision' => VolunteerHoursSubmissionStatus::Approved->value,
            ])
            ->assertRedirectToRoute('organizations.campaigns.tasks.show', [$organization, $campaign, $task]);

        $this->assertSame(VolunteerTaskAssignmentStatus::Completed, $assignment->fresh()->status);
        $this->assertSame(VolunteerHoursSubmissionStatus::Approved, $submission->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'target_type' => Organization::class,
            'target_id' => $organization->getKey(),
            'action' => 'organization.volunteer_hours_reviewed',
        ]);
        $this->assertDatabaseMissing('volunteer_task_assignments', [
            'volunteer_task_id' => $task->getKey(),
            'volunteer_profile_id' => $secondProfile->getKey(),
        ]);
    }

    public function test_only_verified_active_organization_volunteers_can_be_assigned(): void
    {
        [$organization, $admin, $municipality, $campaign] = $this->createVerifiedCampaign();
        $startsAt = CarbonImmutable::now(VolunteerTask::TIMEZONE)->addDays(2)->setTime(9, 0);
        $task = VolunteerTask::factory()->for($campaign)->create([
            'starts_at' => $startsAt->utc(),
            'ends_at' => $startsAt->setTime(11, 0)->utc(),
        ]);
        [, $pendingProfile] = $this->addVolunteerMember(
            $organization,
            $municipality,
            [VolunteerCategory::CommunitySupport->value],
            [],
            $startsAt->isoWeekday(),
            status: VolunteerProfileStatus::Pending,
        );

        $this->actingAs($admin)
            ->post(route('organizations.campaigns.tasks.assignments.store', [$organization, $campaign, $task]), [
                'volunteer_profile_id' => $pendingProfile->getKey(),
            ])
            ->assertSessionHasErrors([
                'volunteer_profile_id' => __('volunteer.task_management.member_not_available'),
            ]);

        $this->assertDatabaseCount('volunteer_task_assignments', 0);
    }

    /**
     * @return array{Organization, User, Municipality, Campaign}
     */
    private function createVerifiedCampaign(): array
    {
        $organization = Organization::factory()->create(['status' => OrganizationStatus::Verified]);
        $admin = User::factory()->create();
        OrganizationMembership::factory()
            ->for($organization)
            ->for($admin, 'user')
            ->create([
                'role' => OrganizationMembershipRole::Admin,
                'status' => OrganizationMembershipStatus::Active,
            ]);
        $municipality = Municipality::factory()->create();
        $organization->municipalities()->attach($municipality);
        $campaign = Campaign::factory()
            ->for($organization)
            ->for($municipality)
            ->for($admin, 'createdBy')
            ->create([
                'category' => VolunteerCategory::CommunityCleanup,
            ]);

        return [$organization, $admin, $municipality, $campaign];
    }

    /**
     * @param  list<string>  $categories
     * @param  list<int>  $skillIds
     * @return array{User, VolunteerProfile}
     */
    private function addVolunteerMember(
        Organization $organization,
        Municipality $municipality,
        array $categories,
        array $skillIds,
        int $dayOfWeek,
        string $availableFrom = '08:00',
        string $availableUntil = '18:00',
        VolunteerProfileStatus $status = VolunteerProfileStatus::Verified,
    ): array {
        $user = User::factory()->create();
        $profile = VolunteerProfile::factory()->for($user)->create([
            'service_categories' => $categories,
            'status' => $status,
        ]);
        $profile->municipalities()->attach($municipality);
        $profile->skills()->sync($skillIds);
        $profile->availabilitySlots()->create([
            'day_of_week' => $dayOfWeek,
            'start_time' => $availableFrom,
            'end_time' => $availableUntil,
        ]);
        OrganizationMembership::factory()
            ->for($organization)
            ->for($user, 'user')
            ->create([
                'role' => OrganizationMembershipRole::Volunteer,
                'status' => OrganizationMembershipStatus::Active,
            ]);

        return [$user, $profile];
    }
}
