<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Municipality;
use App\Models\User;
use Database\Seeders\KosovoMunicipalitySeeder;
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

    public function test_kosovo_municipality_seeder_is_idempotent_and_preserves_existing_ids(): void
    {
        $existing = Municipality::factory()->create([
            'name' => 'Prishtinë',
            'description' => 'Existing municipality description',
        ]);

        $this->seed(KosovoMunicipalitySeeder::class);
        $this->seed(KosovoMunicipalitySeeder::class);

        $this->assertDatabaseCount('municipalities', 38);
        $this->assertDatabaseHas('municipalities', [
            'id' => $existing->id,
            'identifier' => 'prishtine',
            'name_en' => 'Pristina',
            'name_sr' => 'Priština',
            'description' => 'Existing municipality description',
            'official_website' => null,
        ]);

        $prishtine = Municipality::query()->where('identifier', 'prishtine')->firstOrFail();

        $this->assertSame($existing->id, $prishtine->id);
        $this->assertSame('Pristina', $prishtine->localizedName('en'));
        $this->assertSame('Prishtinë', $prishtine->localizedName('sq'));
        $this->assertSame('Priština', $prishtine->localizedName('sr'));
    }

    private function createSuperAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::SuperAdmin])->save();

        return $admin;
    }
}
