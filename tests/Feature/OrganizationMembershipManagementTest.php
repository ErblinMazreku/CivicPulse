<?php

namespace Tests\Feature;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Enums\UserRole;
use App\Enums\VolunteerProfileStatus;
use App\Models\Municipality;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use App\Models\VolunteerProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationMembershipManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_admin_can_manage_members_across_multiple_organizations(): void
    {
        [$firstOrganization, $firstAdmin] = $this->createVerifiedOrganizationWithAdmin();
        [$secondOrganization] = $this->createVerifiedOrganizationWithAdmin();
        $volunteer = User::factory()->create();
        VolunteerProfile::factory()->for($volunteer)->create([
            'status' => VolunteerProfileStatus::Verified,
        ]);

        $this->actingAs($firstAdmin)
            ->post(route('organizations.members.store', $firstOrganization), [
                'email' => $volunteer->email,
                'role' => OrganizationMembershipRole::Volunteer->value,
            ])
            ->assertRedirectToRoute('organizations.members.index', ['organization' => $firstOrganization->getKey()]);

        $this->actingAs($this->membershipAdmin($secondOrganization))
            ->post(route('organizations.members.store', $secondOrganization), [
                'email' => $volunteer->email,
                'role' => OrganizationMembershipRole::Member->value,
            ])
            ->assertRedirectToRoute('organizations.members.index', ['organization' => $secondOrganization->getKey()]);

        $this->assertDatabaseHas('organization_memberships', [
            'organization_id' => $firstOrganization->getKey(),
            'user_id' => $volunteer->getKey(),
            'role' => OrganizationMembershipRole::Volunteer->value,
            'status' => OrganizationMembershipStatus::Active->value,
        ]);
        $this->assertDatabaseHas('organization_memberships', [
            'organization_id' => $secondOrganization->getKey(),
            'user_id' => $volunteer->getKey(),
            'role' => OrganizationMembershipRole::Member->value,
            'status' => OrganizationMembershipStatus::Active->value,
        ]);
        $this->assertSame(UserRole::Citizen, $volunteer->fresh()->role);
        $this->assertSame(2, $volunteer->organizations()->count());
        $this->assertDatabaseCount('audit_logs', 2);
    }

    public function test_organization_admin_can_update_profile_and_service_municipalities(): void
    {
        [$organization, $admin] = $this->createVerifiedOrganizationWithAdmin();
        $oldMunicipality = Municipality::factory()->create(['name' => 'Gjilan']);
        $newMunicipality = Municipality::factory()->create(['name' => 'Gjakovë']);
        $organization->municipalities()->attach($oldMunicipality);

        $this->actingAs($admin)
            ->put(route('organizations.profile.update', $organization), [
                'name' => 'Organizata e Re',
                'description' => 'Përshkrimi i përditësuar.',
                'contact_email' => 'kontakt@example.test',
                'contact_phone' => '+38349111222',
                'website' => 'https://example.test',
                'municipality_ids' => [$newMunicipality->getKey()],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('organizations', [
            'id' => $organization->getKey(),
            'name' => 'Organizata e Re',
            'contact_email' => 'kontakt@example.test',
        ]);
        $this->assertSame(
            [$newMunicipality->getKey()],
            $organization->fresh()->municipalities()->pluck('municipalities.id')->all(),
        );
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->getKey(),
            'action' => 'organization.profile_updated',
            'target_id' => $organization->getKey(),
        ]);
    }

    public function test_organization_admin_cannot_access_another_organizations_dashboard_or_members(): void
    {
        [$organization, $admin] = $this->createVerifiedOrganizationWithAdmin();
        [$otherOrganization] = $this->createVerifiedOrganizationWithAdmin();
        $newMember = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('organizations.dashboard', $otherOrganization))
            ->assertNotFound();

        $this->actingAs($admin)
            ->post(route('organizations.members.store', $otherOrganization), [
                'email' => $newMember->email,
                'role' => OrganizationMembershipRole::Volunteer->value,
            ])
            ->assertNotFound();

        $this->assertDatabaseMissing('organization_memberships', [
            'organization_id' => $otherOrganization->getKey(),
            'user_id' => $admin->getKey(),
        ]);
        $this->assertSame(1, $organization->memberships()->count());
    }

    public function test_unverified_account_cannot_be_added_to_an_organization(): void
    {
        [$organization, $admin] = $this->createVerifiedOrganizationWithAdmin();
        $unverifiedUser = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->post(route('organizations.members.store', $organization), [
                'email' => $unverifiedUser->email,
                'role' => OrganizationMembershipRole::Volunteer->value,
            ])
            ->assertSessionHasErrors([
                'email' => __('organizations.validation.member_must_be_active_and_verified'),
            ]);

        $this->assertDatabaseMissing('organization_memberships', [
            'organization_id' => $organization->getKey(),
            'user_id' => $unverifiedUser->getKey(),
        ]);
    }

    public function test_organization_requires_verified_profile_before_assigning_volunteer_role(): void
    {
        [$organization, $admin] = $this->createVerifiedOrganizationWithAdmin();
        $member = User::factory()->create();
        $member->forceFill(['role' => UserRole::Volunteer])->save();

        $this->actingAs($admin)
            ->post(route('organizations.members.store', $organization), [
                'email' => $member->email,
                'role' => OrganizationMembershipRole::Volunteer->value,
            ])
            ->assertSessionHasErrors([
                'role' => __('organizations.validation.verified_volunteer_profile_required'),
            ]);

        $this->post(route('organizations.members.store', $organization), [
            'email' => $member->email,
            'role' => OrganizationMembershipRole::Member->value,
        ])->assertRedirect();

        $membership = OrganizationMembership::query()
            ->where('organization_id', $organization->getKey())
            ->where('user_id', $member->getKey())
            ->sole();

        $this->patch(route('organizations.members.update', [$organization, $membership]), [
            'role' => OrganizationMembershipRole::Volunteer->value,
            'status' => OrganizationMembershipStatus::Active->value,
        ])->assertSessionHasErrors([
            'role' => __('organizations.validation.verified_volunteer_profile_required'),
        ]);

        $this->assertSame(OrganizationMembershipRole::Member, $membership->fresh()->role);
    }

    public function test_organization_must_retain_at_least_one_active_administrator(): void
    {
        [$organization, $admin, $adminMembership] = $this->createVerifiedOrganizationWithAdmin();

        $this->actingAs($admin)
            ->patch(route('organizations.members.update', [$organization, $adminMembership]), [
                'role' => OrganizationMembershipRole::Admin->value,
                'status' => OrganizationMembershipStatus::Removed->value,
            ])
            ->assertSessionHasErrors([
                'status' => __('organizations.validation.last_admin_required'),
            ]);

        $this->assertSame(OrganizationMembershipStatus::Active, $adminMembership->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_non_admin_member_cannot_open_organization_management_pages(): void
    {
        [$organization] = $this->createVerifiedOrganizationWithAdmin();
        $member = User::factory()->create();
        OrganizationMembership::factory()->for($organization)->for($member, 'user')->create([
            'role' => OrganizationMembershipRole::Member,
            'status' => OrganizationMembershipStatus::Active,
        ]);

        $this->actingAs($member)
            ->get(route('organizations.members.index', $organization))
            ->assertNotFound();
    }

    public function test_active_organization_admin_can_open_dashboard_profile_and_member_pages(): void
    {
        [$organization, $admin] = $this->createVerifiedOrganizationWithAdmin();
        $municipality = Municipality::factory()->create(['name' => 'Prizren']);
        $organization->municipalities()->attach($municipality);
        $volunteer = User::factory()->create();
        VolunteerProfile::factory()->for($volunteer)->create([
            'status' => VolunteerProfileStatus::Verified,
        ]);
        OrganizationMembership::factory()->for($organization)->for($volunteer, 'user')->create([
            'role' => OrganizationMembershipRole::Volunteer,
            'status' => OrganizationMembershipStatus::Active,
        ]);
        $pendingVolunteer = User::factory()->create();
        VolunteerProfile::factory()->for($pendingVolunteer)->create([
            'status' => VolunteerProfileStatus::Pending,
        ]);
        OrganizationMembership::factory()->for($organization)->for($pendingVolunteer, 'user')->create([
            'role' => OrganizationMembershipRole::Volunteer,
            'status' => OrganizationMembershipStatus::Active,
        ]);

        $this->actingAs($admin)
            ->get(route('organizations.dashboard', $organization))
            ->assertOk()
            ->assertSee('Prizren')
            ->assertViewHas('organization', fn (Organization $dashboardOrganization): bool => (
                $dashboardOrganization->active_members_count === 3
                && $dashboardOrganization->active_volunteers_count === 1
                && $dashboardOrganization->municipalities->count() === 1
            ));

        $this->get(route('organizations.profile.edit', $organization))
            ->assertOk()
            ->assertSee($organization->name);

        $this->get(route('organizations.members.index', $organization))
            ->assertOk()
            ->assertSee($volunteer->email);
    }

    public function test_removed_member_no_longer_sees_verified_organization_in_their_list(): void
    {
        [$organization] = $this->createVerifiedOrganizationWithAdmin();
        $formerMember = User::factory()->create();
        OrganizationMembership::factory()->for($organization)->for($formerMember, 'user')->create([
            'role' => OrganizationMembershipRole::Member,
            'status' => OrganizationMembershipStatus::Removed,
        ]);

        $this->actingAs($formerMember)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertDontSee($organization->name);
    }

    /**
     * @return array{Organization, User, OrganizationMembership}
     */
    private function createVerifiedOrganizationWithAdmin(): array
    {
        $organization = Organization::factory()->create(['status' => OrganizationStatus::Verified]);
        $admin = User::factory()->create();
        $membership = OrganizationMembership::factory()
            ->for($organization)
            ->for($admin, 'user')
            ->create([
                'role' => OrganizationMembershipRole::Admin,
                'status' => OrganizationMembershipStatus::Active,
            ]);

        return [$organization, $admin, $membership];
    }

    private function membershipAdmin(Organization $organization): User
    {
        $admin = User::factory()->create();
        OrganizationMembership::factory()->for($organization)->for($admin, 'user')->create([
            'role' => OrganizationMembershipRole::Admin,
            'status' => OrganizationMembershipStatus::Active,
        ]);

        return $admin;
    }
}
