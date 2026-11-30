<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\VolunteerProfileStatus;
use App\Models\Municipality;
use App\Models\User;
use App\Models\VolunteerProfile;
use App\Models\VolunteerSkill;
use Database\Seeders\VolunteerSkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminVolunteerProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_verify_profile_and_record_review(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();
        $profile = VolunteerProfile::factory()->for($user)->create();

        $this->actingAs($admin)
            ->patch(route('admin.volunteers.status.update', $profile), [
                'status' => VolunteerProfileStatus::Verified->value,
            ])
            ->assertRedirectToRoute('admin.volunteers.show', ['volunteerProfile' => $profile->getKey()]);

        $this->assertSame(VolunteerProfileStatus::Verified, $profile->fresh()->status);
        $this->assertSame($admin->getKey(), $profile->fresh()->reviewed_by);
        $this->assertNotNull($profile->fresh()->reviewed_at);
        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->getKey(),
            'action' => 'volunteer.status_changed',
            'target_type' => VolunteerProfile::class,
            'target_id' => $profile->getKey(),
        ]);
    }

    public function test_super_admin_can_filter_and_open_volunteer_profiles(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create(['name' => 'Arta Vullnetarja']);
        $profile = VolunteerProfile::factory()->for($user)->create([
            'bio' => 'Ndihmoj në komunitet.',
            'custom_skills' => ['First aid'],
        ]);
        $municipality = Municipality::factory()->create(['name' => 'Prizren']);
        $profile->municipalities()->attach($municipality);
        $skill = VolunteerSkill::query()->where('slug', 'transport')->sole();
        $profile->skills()->attach($skill);
        $profile->availabilitySlots()->create([
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '12:00',
        ]);
        $rejectedUser = User::factory()->create(['name' => 'Rejected Person']);
        VolunteerProfile::factory()->for($rejectedUser)->create([
            'status' => VolunteerProfileStatus::Rejected,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.volunteers.index', [
                'search' => 'Arta',
                'status' => VolunteerProfileStatus::Pending->value,
            ]))
            ->assertOk()
            ->assertSee($user->name)
            ->assertDontSee('Rejected Person');

        $this->get(route('admin.volunteers.show', $profile))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('Prizren')
            ->assertSee(__('volunteer.skills.catalog.transport'))
            ->assertSee('First aid')
            ->assertSee('09:00');
    }

    public function test_rejected_profile_cannot_be_verified_again_without_resubmission(): void
    {
        $admin = $this->createSuperAdmin();
        $profile = VolunteerProfile::factory()->create([
            'status' => VolunteerProfileStatus::Rejected,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.volunteers.status.update', $profile), [
                'status' => VolunteerProfileStatus::Verified->value,
            ])
            ->assertSessionHasErrors([
                'status' => __('volunteer.admin.status_transition_invalid'),
            ]);

        $this->assertSame(VolunteerProfileStatus::Rejected, $profile->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_super_admin_cannot_verify_profile_with_unverified_user_email(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->unverified()->create();
        $profile = VolunteerProfile::factory()->for($user)->create();

        $this->actingAs($admin)
            ->patch(route('admin.volunteers.status.update', $profile), [
                'status' => VolunteerProfileStatus::Verified->value,
            ])
            ->assertSessionHasErrors([
                'status' => __('volunteer.admin.user_must_be_active_and_verified'),
            ]);

        $this->assertSame(VolunteerProfileStatus::Pending, $profile->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_super_admin_cannot_verify_profile_for_inactive_account(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create(['is_active' => false]);
        $profile = VolunteerProfile::factory()->for($user)->create();

        $this->actingAs($admin)
            ->patch(route('admin.volunteers.status.update', $profile), [
                'status' => VolunteerProfileStatus::Verified->value,
            ])
            ->assertSessionHasErrors([
                'status' => __('volunteer.admin.user_must_be_active_and_verified'),
            ]);

        $this->assertSame(VolunteerProfileStatus::Pending, $profile->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_non_super_admin_cannot_review_volunteer_profiles(): void
    {
        $user = User::factory()->create();
        $profile = VolunteerProfile::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.volunteers.index'))
            ->assertForbidden();

        $this->patch(route('admin.volunteers.status.update', $profile), [
            'status' => VolunteerProfileStatus::Verified->value,
        ])->assertForbidden();

        $this->assertSame(VolunteerProfileStatus::Pending, $profile->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
