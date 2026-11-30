<?php

namespace Tests\Feature;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Enums\VolunteerCategory;
use App\Models\Campaign;
use App\Models\Municipality;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\Report;
use App\Models\User;
use App\Models\VolunteerSkill;
use App\Models\VolunteerTask;
use Carbon\CarbonImmutable;
use Database\Seeders\VolunteerSkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_organization_admin_can_create_report_linked_campaign_and_task(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        [$organization, $admin, $municipality] = $this->createVerifiedOrganizationWithAdmin();
        $report = Report::factory()->create();
        $report->forceFill(['municipality_id' => $municipality->getKey()])->save();

        $this->actingAs($admin)
            ->post(route('organizations.campaigns.store', $organization), [
                'title' => 'Park restoration',
                'description' => 'Clean the park and repair its garden beds.',
                'category' => VolunteerCategory::CommunityCleanup->value,
                'municipality_id' => $municipality->getKey(),
                'report_id' => $report->getKey(),
            ])
            ->assertRedirect();

        $campaign = Campaign::query()->sole();
        $this->assertSame($report->getKey(), $campaign->report_id);
        $this->assertSame(VolunteerCategory::CommunityCleanup, $campaign->category);

        $startsAt = CarbonImmutable::now(VolunteerTask::TIMEZONE)->addDays(3)->setTime(9, 0);
        $endsAt = $startsAt->setTime(12, 0);
        $skill = VolunteerSkill::query()->where('slug', 'park_cleanup')->sole();

        $response = $this->post(route('organizations.campaigns.tasks.store', [$organization, $campaign]), [
            'title' => 'Community park cleanup',
            'description' => 'Collect litter and prepare the flower beds.',
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $endsAt->format('Y-m-d\TH:i'),
            'capacity' => 4,
            'skill_ids' => [$skill->getKey()],
        ]);
        $response->assertRedirect()->assertSessionHasNoErrors();

        $task = VolunteerTask::query()->sole();
        $response->assertRedirectToRoute('organizations.campaigns.tasks.show', [$organization, $campaign, $task])
            ->assertSessionHasNoErrors();
        $this->assertSame($startsAt->format('Y-m-d H:i'), $task->starts_at->setTimezone(VolunteerTask::TIMEZONE)->format('Y-m-d H:i'));
        $this->assertDatabaseHas('volunteer_task_skill', [
            'volunteer_task_id' => $task->getKey(),
            'volunteer_skill_id' => $skill->getKey(),
        ]);
        $this->assertDatabaseCount('audit_logs', 2);
    }

    public function test_campaign_rejects_municipalities_outside_service_area_and_mismatched_reports(): void
    {
        [$organization, $admin, $municipality] = $this->createVerifiedOrganizationWithAdmin();
        $outsideMunicipality = Municipality::factory()->create();
        $report = Report::factory()->create();
        $report->forceFill(['municipality_id' => $outsideMunicipality->getKey()])->save();

        $payload = [
            'title' => 'Community action',
            'description' => 'A practical neighborhood activity.',
            'category' => VolunteerCategory::CommunitySupport->value,
            'municipality_id' => $municipality->getKey(),
            'report_id' => $report->getKey(),
        ];

        $this->actingAs($admin)
            ->post(route('organizations.campaigns.store', $organization), $payload)
            ->assertSessionHasErrors([
                'report_id' => __('volunteer.campaigns.validation.report_municipality_mismatch'),
            ]);

        $payload['report_id'] = null;
        $payload['municipality_id'] = $outsideMunicipality->getKey();

        $this->post(route('organizations.campaigns.store', $organization), $payload)
            ->assertSessionHasErrors([
                'municipality_id' => __('volunteer.campaigns.validation.municipality_not_served'),
            ]);

        $this->assertDatabaseCount('campaigns', 0);
    }

    public function test_campaign_routes_hide_other_organizations_campaigns_and_non_admin_members(): void
    {
        [$organization, $admin] = $this->createVerifiedOrganizationWithAdmin();
        [$otherOrganization] = $this->createVerifiedOrganizationWithAdmin();
        $otherCampaign = Campaign::factory()->for($otherOrganization)->create();
        $member = User::factory()->create();
        OrganizationMembership::factory()
            ->for($organization)
            ->for($member, 'user')
            ->create([
                'role' => OrganizationMembershipRole::Member,
                'status' => OrganizationMembershipStatus::Active,
            ]);

        $this->actingAs($admin)
            ->get(route('organizations.campaigns.show', [$organization, $otherCampaign]))
            ->assertNotFound();

        $this->actingAs($member)
            ->get(route('organizations.campaigns.index', $organization))
            ->assertNotFound();
    }

    /**
     * @return array{Organization, User, Municipality}
     */
    private function createVerifiedOrganizationWithAdmin(): array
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

        return [$organization, $admin, $municipality];
    }
}
