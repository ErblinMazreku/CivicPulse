<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_manage_only_their_own_profile_unless_they_are_super_admins(): void
    {
        $citizen = User::factory()->create();
        $otherCitizen = User::factory()->create();
        $superAdmin = User::factory()->create();
        $superAdmin->forceFill(['role' => UserRole::SuperAdmin])->save();

        $this->assertTrue(Gate::forUser($citizen)->allows('view', $citizen));
        $this->assertTrue(Gate::forUser($citizen)->allows('update', $citizen));
        $this->assertFalse(Gate::forUser($citizen)->allows('view', $otherCitizen));
        $this->assertFalse(Gate::forUser($citizen)->allows('update', $otherCitizen));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('view', $otherCitizen));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('update', $otherCitizen));
    }

    public function test_only_super_admin_can_assign_user_roles(): void
    {
        $citizen = User::factory()->create();
        $target = User::factory()->create();
        $superAdmin = User::factory()->create();
        $superAdmin->forceFill(['role' => UserRole::SuperAdmin])->save();

        $this->assertFalse(Gate::forUser($citizen)->allows('changeRole', $target));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('changeRole', $target));
        $this->assertFalse(Gate::forUser($citizen)->allows('access-administration'));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('access-administration'));
    }

    public function test_role_middleware_forbids_citizens_from_super_admin_routes(): void
    {
        $citizen = User::factory()->create();

        Route::get('/__test/super-admin', static fn () => response()->noContent())
            ->middleware(['auth', 'role:super_admin']);

        $this->actingAs($citizen)->get('/__test/super-admin')->assertForbidden();
    }

    public function test_role_middleware_allows_super_admins_on_super_admin_routes(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->forceFill(['role' => UserRole::SuperAdmin])->save();

        Route::get('/__test/super-admin', static fn () => response()->noContent())
            ->middleware(['auth', 'role:super_admin']);

        $this->actingAs($superAdmin)->get('/__test/super-admin')->assertNoContent();
    }

    public function test_verified_account_can_be_bootstrapped_as_super_admin_from_the_console(): void
    {
        $user = User::factory()->create();

        $this->artisan('civicpulse:grant-super-admin', ['email' => $user->email])
            ->assertExitCode(0);

        $this->assertSame(UserRole::SuperAdmin, $user->fresh()->role);
    }

    public function test_unverified_account_cannot_be_bootstrapped_as_super_admin(): void
    {
        $user = User::factory()->unverified()->create();

        $this->artisan('civicpulse:grant-super-admin', ['email' => $user->email])
            ->assertExitCode(1);

        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
    }
}
