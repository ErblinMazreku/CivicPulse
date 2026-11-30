<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MobileNavigationDockTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{UserRole, list<string>}>
     */
    public static function roleNavigationDestinations(): array
    {
        return [
            'citizen' => [
                UserRole::Citizen,
                ['reports.index', 'reports.create', 'profile.edit'],
            ],
            'volunteer' => [
                UserRole::Volunteer,
                ['volunteer.assignments.index', 'organizations.index', 'volunteer.profile'],
            ],
            'organization administrator' => [
                UserRole::OrganizationAdmin,
                ['organizations.index', 'organizations.apply', 'reports.index'],
            ],
            'municipality administrator' => [
                UserRole::MunicipalityAdmin,
                ['municipality.dashboard', 'reports.index', 'reports.create'],
            ],
            'super administrator' => [
                UserRole::SuperAdmin,
                ['admin.dashboard', 'admin.users.index', 'admin.municipalities.index', 'admin.reports.index', 'admin.audit-logs.index'],
            ],
        ];
    }

    #[DataProvider('roleNavigationDestinations')]
    public function test_authenticated_users_see_navigation_for_existing_role_routes(UserRole $role, array $routeNames): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk()
            ->assertSee(__('ui.dock.navigation'));

        foreach ($routeNames as $routeName) {
            $response->assertSee(route($routeName), false);
        }
    }

    public function test_guests_see_public_mobile_navigation_destinations(): void
    {
        $response = $this->get(route('reports.create'));

        $response->assertOk()
            ->assertSee(__('ui.dock.navigation'))
            ->assertSee('data-mobile-navigation-dock', false)
            ->assertSee(route('reports.index'), false)
            ->assertSee(route('reports.create'), false)
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertDontSee('data-nav-toggle', false)
            ->assertDontSee(route('profile.edit'), false);
    }

    public function test_dock_identifies_the_current_page_inside_more_navigation(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee(__('ui.dock.more_current_page', ['page' => __('home.navigation.about')]))
            ->assertSee('aria-current="page"', false);
    }
}
