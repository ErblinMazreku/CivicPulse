<?php

namespace Tests\Feature;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Municipality;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MunicipalityDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_municipality_admin_only_sees_reports_assigned_to_their_municipality(): void
    {
        $municipality = Municipality::factory()->create();
        $otherMunicipality = Municipality::factory()->create();
        $admin = $this->createMunicipalityAdmin($municipality);
        $ownReport = Report::factory()->create([
            'title' => 'Report for my municipality',
            'category' => ReportCategory::Pothole,
            'municipality_id' => $municipality->id,
        ]);
        Report::factory()->create([
            'title' => 'Report for another municipality',
            'category' => ReportCategory::TrafficSafety,
            'municipality_id' => $otherMunicipality->id,
        ]);
        Report::factory()->create([
            'title' => 'Unassigned report',
            'municipality_id' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('municipality.dashboard'))
            ->assertOk()
            ->assertSee($ownReport->title)
            ->assertSee(__('municipality.dashboard.categories_title'))
            ->assertSee(ReportCategory::Pothole->label())
            ->assertDontSee(ReportCategory::TrafficSafety->label())
            ->assertDontSee('Report for another municipality')
            ->assertDontSee('Unassigned report');
    }

    public function test_dashboard_route_redirects_municipality_admin_to_their_dashboard(): void
    {
        $admin = $this->createMunicipalityAdmin(Municipality::factory()->create());

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirectToRoute('municipality.dashboard');
    }

    public function test_municipality_admin_can_update_status_of_an_assigned_report(): void
    {
        $municipality = Municipality::factory()->create();
        $admin = $this->createMunicipalityAdmin($municipality);
        $report = Report::factory()->create([
            'municipality_id' => $municipality->id,
            'status' => ReportStatus::Submitted,
        ]);

        $this->actingAs($admin)
            ->patch(route('municipality.reports.status.update', $report), [
                'status' => ReportStatus::InProgress->value,
            ])
            ->assertRedirect();

        $this->assertSame(ReportStatus::InProgress, $report->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'report.updated',
            'target_type' => Report::class,
            'target_id' => $report->id,
        ]);
    }

    public function test_municipality_admin_cannot_update_another_municipality_report(): void
    {
        $adminMunicipality = Municipality::factory()->create();
        $otherMunicipality = Municipality::factory()->create();
        $admin = $this->createMunicipalityAdmin($adminMunicipality);
        $report = Report::factory()->create([
            'municipality_id' => $otherMunicipality->id,
            'status' => ReportStatus::Submitted,
        ]);

        $this->actingAs($admin)
            ->patch(route('municipality.reports.status.update', $report), [
                'status' => ReportStatus::Resolved->value,
            ])
            ->assertForbidden();

        $this->assertSame(ReportStatus::Submitted, $report->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_unassigned_municipality_admin_sees_no_unassigned_reports(): void
    {
        $admin = $this->createMunicipalityAdmin(null);
        Report::factory()->create(['title' => 'Must stay hidden']);

        $this->actingAs($admin)
            ->get(route('municipality.dashboard'))
            ->assertOk()
            ->assertSee(__('municipality.dashboard.unassigned'))
            ->assertSee(__('municipality.reports.empty'))
            ->assertDontSee('Must stay hidden');
    }

    private function createMunicipalityAdmin(?Municipality $municipality): User
    {
        $admin = User::factory()->create();
        $admin->forceFill([
            'role' => UserRole::MunicipalityAdmin,
            'municipality_id' => $municipality?->id,
        ])->save();

        return $admin;
    }
}
