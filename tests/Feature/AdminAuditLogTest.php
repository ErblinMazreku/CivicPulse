<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_audited_actions_and_targets(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();
        $target = User::factory()->create(['name' => 'Drita Qytetare']);
        AuditLog::factory()->create([
            'actor_id' => $admin->id,
            'action' => 'user.role_changed',
            'target_type' => User::class,
            'target_id' => $target->id,
            'changes' => [
                'before' => ['role' => UserRole::Citizen->value],
                'after' => ['role' => UserRole::Volunteer->value],
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee(__('admin.audit.actions.user.role_changed'))
            ->assertSee($admin->name)
            ->assertSee($target->name)
            ->assertSee(UserRole::Volunteer->value);
    }

    public function test_citizen_cannot_view_audit_logs(): void
    {
        $citizen = User::factory()->create();

        $this->actingAs($citizen)
            ->get(route('admin.audit-logs.index'))
            ->assertForbidden();
    }
}
