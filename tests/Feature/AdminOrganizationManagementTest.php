<?php

namespace Tests\Feature;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Enums\UserRole;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrganizationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_verify_an_organization_and_activate_its_applicant_membership(): void
    {
        $admin = $this->createSuperAdmin();
        $organization = Organization::factory()->create();
        $applicant = $organization->applicant;
        $membership = OrganizationMembership::factory()
            ->for($organization)
            ->for($applicant, 'user')
            ->create([
                'role' => OrganizationMembershipRole::Admin,
                'status' => OrganizationMembershipStatus::Pending,
            ]);

        $this->actingAs($admin)
            ->patch(route('admin.organizations.status.update', $organization), [
                'status' => OrganizationStatus::Verified->value,
            ])
            ->assertRedirectToRoute('admin.organizations.show', ['organization' => $organization->getKey()]);

        $this->assertSame(OrganizationStatus::Verified, $organization->fresh()->status);
        $this->assertSame($admin->getKey(), $organization->fresh()->reviewed_by);
        $this->assertNotNull($organization->fresh()->reviewed_at);
        $this->assertSame(OrganizationMembershipStatus::Active, $membership->fresh()->status);
        $this->assertSame($admin->getKey(), $membership->fresh()->reviewed_by);
        $this->assertNotNull($membership->fresh()->joined_at);
        $this->assertSame(UserRole::Citizen, $applicant->fresh()->role);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->getKey(),
            'action' => 'organization.status_changed',
            'target_type' => Organization::class,
            'target_id' => $organization->getKey(),
        ]);
    }

    public function test_rejected_application_cannot_be_verified_later(): void
    {
        $admin = $this->createSuperAdmin();
        $organization = Organization::factory()->create(['status' => OrganizationStatus::Rejected]);

        $this->actingAs($admin)
            ->patch(route('admin.organizations.status.update', $organization), [
                'status' => OrganizationStatus::Verified->value,
            ])
            ->assertSessionHasErrors([
                'status' => __('admin.organizations.status_transition_invalid'),
            ]);

        $this->assertSame(OrganizationStatus::Rejected, $organization->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_non_super_admin_cannot_review_an_organization(): void
    {
        $user = User::factory()->create();
        $organization = Organization::factory()->create();

        $this->actingAs($user)
            ->patch(route('admin.organizations.status.update', $organization), [
                'status' => OrganizationStatus::Verified->value,
            ])
            ->assertForbidden();

        $this->assertSame(OrganizationStatus::Pending, $organization->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_super_admin_can_filter_and_open_organization_applications(): void
    {
        $admin = $this->createSuperAdmin();
        $organization = Organization::factory()->create([
            'name' => 'Shoqata e Prishtinës',
            'status' => OrganizationStatus::Pending,
        ]);
        Organization::factory()->create([
            'name' => 'Organizata e Mbyllur',
            'status' => OrganizationStatus::Rejected,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.organizations.index', [
                'search' => 'Prishtinës',
                'status' => OrganizationStatus::Pending->value,
            ]))
            ->assertOk()
            ->assertSee($organization->name)
            ->assertDontSee('Organizata e Mbyllur');

        $this->actingAs($admin)
            ->get(route('admin.organizations.show', $organization))
            ->assertOk()
            ->assertSee($organization->contact_email);
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
