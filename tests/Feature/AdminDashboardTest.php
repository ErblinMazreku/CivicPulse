<?php

namespace Tests\Feature;

use App\Enums\OrganizationStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Enums\VolunteerProfileStatus;
use App\Models\Organization;
use App\Models\Report;
use App\Models\User;
use App\Models\VolunteerProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_sees_statistics_from_existing_records(): void
    {
        $admin = $this->createSuperAdmin();
        Organization::factory()->create([
            'applicant_id' => $admin->id,
        ]);
        Organization::factory()->create([
            'applicant_id' => $admin->id,
            'status' => OrganizationStatus::Verified,
        ]);
        $volunteer = User::factory()->create();
        $volunteer->forceFill(['role' => UserRole::Volunteer])->save();
        VolunteerProfile::factory()->for($volunteer)->create([
            'status' => VolunteerProfileStatus::Verified,
        ]);
        $profileVolunteer = User::factory()->create();
        VolunteerProfile::factory()->for($profileVolunteer)->create([
            'status' => VolunteerProfileStatus::Verified,
        ]);
        $pendingVolunteer = User::factory()->create();
        VolunteerProfile::factory()->for($pendingVolunteer)->create();
        $inactiveVolunteer = User::factory()->create(['is_active' => false]);
        VolunteerProfile::factory()->for($inactiveVolunteer)->create([
            'status' => VolunteerProfileStatus::Verified,
        ]);
        Report::factory()->create();
        Report::factory()->create(['status' => ReportStatus::Resolved]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('metrics', [
                'users' => 5,
                'organizations' => 2,
                'pending_applications' => 1,
                'volunteers' => 2,
                'reports' => 2,
                'open_reports' => 1,
                'resolved_reports' => 1,
            ])
            ->assertViewHas('monthlyActivity', fn ($months): bool => $months->count() === 6);
    }

    public function test_super_admin_can_review_recent_users_and_reports_from_the_dashboard(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create(['name' => 'New Community Member']);
        $report = Report::factory()->create(['title' => 'Streetlight near the library']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('New Community Member')
            ->assertSee($user->email)
            ->assertSee(route('admin.users.show', $user))
            ->assertSee('Streetlight near the library')
            ->assertSee(route('reports.show', $report))
            ->assertViewHas('recentUsers', fn ($recentUsers): bool => $recentUsers->contains('id', $user->id))
            ->assertViewHas('recentReports', fn ($recentReports): bool => $recentReports->contains('id', $report->id));
    }

    public function test_citizen_cannot_view_the_administration_dashboard(): void
    {
        $citizen = User::factory()->create();

        $this->actingAs($citizen)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_sign_in_from_the_administration_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirectToRoute('login');
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
