<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_search_and_filter_user_accounts(): void
    {
        $admin = $this->createSuperAdmin();
        $matchingUser = User::factory()->create(['name' => 'Arta Qytetare']);
        $otherUser = User::factory()->create(['name' => 'Blerim Qytetar']);

        $response = $this->actingAs($admin)->get(route('admin.users.index', [
            'search' => 'Arta',
            'role' => UserRole::Citizen->value,
            'status' => 'active',
        ]));

        $response->assertOk()
            ->assertSee($matchingUser->name)
            ->assertDontSee($otherUser->email);
    }

    public function test_super_admin_can_change_a_user_role_and_the_change_is_audited(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $user), [
                'role' => UserRole::Volunteer->value,
            ])
            ->assertRedirectToRoute('admin.users.show', ['user' => $user->id]);

        $this->assertSame(UserRole::Volunteer, $user->fresh()->role);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'user.role_changed',
            'target_type' => User::class,
            'target_id' => $user->id,
        ]);
    }

    public function test_super_admin_can_assign_a_municipality_admin_to_a_municipality(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();
        $municipality = Municipality::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $user), [
                'role' => UserRole::MunicipalityAdmin->value,
                'municipality_id' => $municipality->id,
            ])
            ->assertRedirectToRoute('admin.users.show', ['user' => $user->id]);

        $this->assertSame(UserRole::MunicipalityAdmin, $user->fresh()->role);
        $this->assertSame($municipality->id, $user->fresh()->municipality_id);

        $auditLog = AuditLog::query()->where('action', 'user.role_changed')->firstOrFail();

        $this->assertSame([
            'before' => [
                'role' => UserRole::Citizen->value,
                'municipality_id' => null,
            ],
            'after' => [
                'role' => UserRole::MunicipalityAdmin->value,
                'municipality_id' => $municipality->id,
            ],
        ], $auditLog->changes);
    }

    public function test_super_admin_must_choose_a_municipality_for_a_municipality_admin(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $user), [
                'role' => UserRole::MunicipalityAdmin->value,
            ])
            ->assertSessionHasErrors(['municipality_id']);

        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertNull($user->fresh()->municipality_id);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_citizen_cannot_change_a_user_role(): void
    {
        $citizen = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($citizen)
            ->patch(route('admin.users.role.update', $user), [
                'role' => UserRole::SuperAdmin->value,
            ])
            ->assertForbidden();

        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_super_admin_cannot_change_own_role(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $admin), [
                'role' => UserRole::Citizen->value,
            ])
            ->assertForbidden();

        $this->assertSame(UserRole::SuperAdmin, $admin->fresh()->role);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_super_admin_cannot_suspend_own_account(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $admin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_invalid_role_is_rejected_without_changing_the_account(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $user), [
                'role' => 'platform_owner',
            ])
            ->assertSessionHasErrors(['role']);

        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_super_admin_can_suspend_an_account_and_the_change_is_audited(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $user))
            ->assertRedirectToRoute('admin.users.show', ['user' => $user->id]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
            'suspended_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'user.suspended',
            'target_id' => $user->id,
        ]);
    }

    public function test_super_admin_can_reactivate_a_suspended_account(): void
    {
        $admin = $this->createSuperAdmin();
        $user = User::factory()->create();
        $user->forceFill([
            'is_active' => false,
            'suspended_at' => now(),
            'suspended_by' => $admin->id,
        ])->save();

        $this->actingAs($admin)
            ->patch(route('admin.users.reactivate', $user))
            ->assertRedirectToRoute('admin.users.show', ['user' => $user->id]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
            'suspended_at' => null,
            'suspended_by' => null,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'user.reactivated',
            'target_id' => $user->id,
        ]);
    }

    public function test_suspended_account_cannot_sign_in(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors([
            'email' => __('auth.credentials_invalid'),
        ]);

        $this->assertGuest();
    }

    public function test_suspended_session_is_logged_out_on_its_next_protected_request(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors([
                'email' => __('auth.account_suspended'),
            ]);

        $this->assertGuest();
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
