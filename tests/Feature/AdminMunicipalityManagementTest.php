<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMunicipalityManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_and_view_municipalities(): void
    {
        $admin = $this->createSuperAdmin();

        $this->actingAs($admin)
            ->post(route('admin.municipalities.store'), ['name' => 'Prishtinë'])
            ->assertRedirectToRoute('admin.municipalities.index')
            ->assertSessionHas('status');

        $municipality = Municipality::query()->where('name', 'Prishtinë')->firstOrFail();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'municipality.created',
            'target_type' => Municipality::class,
            'target_id' => $municipality->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.municipalities.index'))
            ->assertOk()
            ->assertSee('Prishtinë');
    }

    public function test_duplicate_municipality_names_are_rejected(): void
    {
        $admin = $this->createSuperAdmin();
        Municipality::factory()->create(['name' => 'Prishtinë']);

        $this->actingAs($admin)
            ->post(route('admin.municipalities.store'), ['name' => 'Prishtinë'])
            ->assertSessionHasErrors(['name']);

        $this->assertDatabaseCount('municipalities', 1);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
