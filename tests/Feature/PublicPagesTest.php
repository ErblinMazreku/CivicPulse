<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_and_how_it_works_are_separate_public_pages(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee(__('home.about_page.title'))
            ->assertSee(__('home.about_page.citizens_title'))
            ->assertSee(route('how-it-works'), false);

        $this->get(route('how-it-works'))
            ->assertOk()
            ->assertSee(__('home.how_page.title'))
            ->assertSee(__('home.how_page.report_title'))
            ->assertSee(__('home.how_page.participate_title'))
            ->assertSee(route('reports.create'), false);
    }

    public function test_public_navigation_connects_pages_and_exposes_theme_control(): void
    {
        $this->get(route('reports.index'))
            ->assertOk()
            ->assertSee(route('home'), false)
            ->assertSee(route('reports.create'), false)
            ->assertSee(route('about'), false)
            ->assertSee(route('how-it-works'), false)
            ->assertSee('data-mobile-navigation-dock', false)
            ->assertSee('cp-language-switcher', false)
            ->assertSee('English')
            ->assertSee('Shqip')
            ->assertSee('data-theme-toggle', false);
    }

    public function test_home_page_has_branded_loading_feedback_and_kosovo_context(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-initial-loader', false)
            ->assertSee(__('ui.loading.description'))
            ->assertSee(__('home.hero.eyebrow'))
            ->assertSee(__('home.footer'))
            ->assertSee(__('ui.footer.explore'))
            ->assertSee(__('ui.footer.participate'))
            ->assertSee(__('ui.footer.copyright'));
    }

    public function test_authenticated_desktop_navigation_groups_workspace_links_in_account_menu(): void
    {
        $admin = User::factory()->create([
            'email_verified_at' => now(),
            'role' => UserRole::SuperAdmin,
        ]);

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('cp-account-menu', false)
            ->assertSee(__('auth.nav.account'))
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('profile.edit'), false)
            ->assertSee(route('organizations.index'), false);
    }

    public function test_theme_control_is_available_in_authenticated_admin_layout(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('data-mobile-navigation-dock', false)
            ->assertSee('data-initial-loader', false)
            ->assertSee('cp-site-footer', false);
    }
}
