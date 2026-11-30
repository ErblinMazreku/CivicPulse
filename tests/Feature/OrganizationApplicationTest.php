<?php

namespace Tests\Feature;

use App\Enums\OrganizationMembershipRole;
use App\Enums\OrganizationMembershipStatus;
use App\Enums\OrganizationStatus;
use App\Enums\UserRole;
use App\Models\Municipality;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_user_can_submit_an_organization_application_without_changing_global_role(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $municipality = Municipality::factory()->create(['name' => 'Peja']);

        $this->actingAs($user)
            ->post(route('organizations.store'), [
                'name' => 'Shoqata e Komunitetit',
                'description' => 'Mbështetje reale për komunitetin lokal.',
                'contact_email' => 'info@komuniteti.example',
                'contact_phone' => '+38344123456',
                'website' => 'https://komuniteti.example',
                'municipality_ids' => [$municipality->id],
                'status' => OrganizationStatus::Verified->value,
                'applicant_id' => $otherUser->id,
                'reviewed_by' => $otherUser->id,
            ])
            ->assertRedirectToRoute('organizations.index');

        $organization = Organization::query()->where('name', 'Shoqata e Komunitetit')->sole();
        $membership = OrganizationMembership::query()
            ->where('organization_id', $organization->getKey())
            ->where('user_id', $user->getKey())
            ->sole();

        $this->assertSame(OrganizationStatus::Pending, $organization->status);
        $this->assertSame($user->getKey(), $organization->applicant_id);
        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertSame(OrganizationMembershipRole::Admin, $membership->role);
        $this->assertSame(OrganizationMembershipStatus::Pending, $membership->status);
        $this->assertSame([$municipality->getKey()], $organization->municipalities()->pluck('municipalities.id')->all());
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->getKey(),
            'action' => 'organization.created',
            'target_type' => Organization::class,
            'target_id' => $organization->getKey(),
        ]);

        $this->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('Shoqata e Komunitetit');
    }

    public function test_application_rejects_service_areas_that_do_not_exist(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('organizations.store'), [
                'name' => 'Shoqata e Re',
                'description' => 'Përshkrim i shërbimeve.',
                'contact_email' => 'info@example.test',
                'municipality_ids' => [999999],
            ])
            ->assertSessionHasErrors([
                'municipality_ids.0' => __('organizations.validation.service_area_invalid'),
            ]);

        $this->assertDatabaseCount('organizations', 0);
        $this->assertDatabaseCount('organization_memberships', 0);
    }

    public function test_unverified_user_is_redirected_before_accessing_organization_application(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('organizations.apply'))
            ->assertRedirectToRoute('verification.notice');
    }
}
