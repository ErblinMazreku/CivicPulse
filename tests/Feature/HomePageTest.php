<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_presents_civicpulse_and_its_three_platform_pillars(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('CivicPulse')
            ->assertSee(route('reports.create'))
            ->assertSee(route('reports.index'))
            ->assertSee('Raporto sfidat e qytetit')
            ->assertSee('Kërko ose ofro ndihmë')
            ->assertSee('Ktheje shqetësimin në veprim')
            ->assertSee('href="'.route('reports.create').'" aria-labelledby="platform-report-title"', false)
            ->assertSee('href="'.route('register').'" aria-labelledby="platform-help-title"', false)
            ->assertSee('href="'.route('reports.index').'" aria-labelledby="platform-action-title"', false);
    }

    public function test_authenticated_user_is_sent_to_the_dashboard_from_the_community_help_card(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk()
            ->assertSee('href="'.route('dashboard').'" aria-labelledby="platform-help-title"', false);
    }
}
