<?php

namespace Tests\Feature;

use App\Enums\ReportCategory;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_filter_reports_by_category_status_priority_and_location(): void
    {
        $admin = $this->createSuperAdmin();
        $matchingReport = Report::factory()->create([
            'title' => 'Ndriçim i dëmtuar',
            'address' => 'Rruga e Parkut',
            'category' => ReportCategory::Streetlight,
            'status' => ReportStatus::InReview,
            'priority' => ReportPriority::High,
        ]);
        $otherReport = Report::factory()->create([
            'title' => 'Raport jashtë filtrit 9842',
            'address' => 'Rruga e Stacionit',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'category' => ReportCategory::Streetlight->value,
                'status' => ReportStatus::InReview->value,
                'priority' => ReportPriority::High->value,
                'location' => 'Parkut',
            ]))
            ->assertOk()
            ->assertSee($matchingReport->title)
            ->assertDontSee($otherReport->title);
    }

    public function test_super_admin_can_update_report_status_and_priority_with_audit_record(): void
    {
        $admin = $this->createSuperAdmin();
        $report = Report::factory()->create([
            'status' => ReportStatus::Submitted,
            'priority' => ReportPriority::Medium,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.reports.update', $report), [
                'status' => ReportStatus::Resolved->value,
                'priority' => ReportPriority::Critical->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => ReportStatus::Resolved->value,
            'priority' => ReportPriority::Critical->value,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'report.updated',
            'target_type' => Report::class,
            'target_id' => $report->id,
        ]);

        $auditLog = AuditLog::query()->where('action', 'report.updated')->firstOrFail();

        $this->assertSame([
            'before' => [
                'status' => ReportStatus::Submitted->value,
                'priority' => ReportPriority::Medium->value,
            ],
            'after' => [
                'status' => ReportStatus::Resolved->value,
                'priority' => ReportPriority::Critical->value,
            ],
        ], $auditLog->changes);
    }

    public function test_super_admin_can_assign_a_report_to_a_municipality(): void
    {
        $admin = $this->createSuperAdmin();
        $report = Report::factory()->create();
        $municipality = Municipality::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.reports.update', $report), [
                'status' => ReportStatus::Submitted->value,
                'priority' => ReportPriority::Medium->value,
                'municipality_id' => $municipality->id,
            ])
            ->assertRedirect();

        $this->assertSame($municipality->id, $report->fresh()->municipality_id);
        $auditLog = AuditLog::query()->where('target_id', $report->id)->firstOrFail();

        $this->assertSame([
            'before' => ['municipality_id' => null],
            'after' => ['municipality_id' => $municipality->id],
        ], $auditLog->changes);
    }

    public function test_citizen_cannot_update_a_report(): void
    {
        $citizen = User::factory()->create();
        $report = Report::factory()->create();

        $this->actingAs($citizen)
            ->patch(route('admin.reports.update', $report), [
                'status' => ReportStatus::Resolved->value,
                'priority' => ReportPriority::Critical->value,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => ReportStatus::Submitted->value,
            'priority' => ReportPriority::Medium->value,
        ]);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_invalid_report_status_and_priority_are_rejected_without_changes(): void
    {
        $admin = $this->createSuperAdmin();
        $report = Report::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.reports.update', $report), [
                'status' => 'closed_without_review',
                'priority' => 'emergency',
            ])
            ->assertSessionHasErrors(['status', 'priority']);

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => ReportStatus::Submitted->value,
            'priority' => ReportPriority::Medium->value,
        ]);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
