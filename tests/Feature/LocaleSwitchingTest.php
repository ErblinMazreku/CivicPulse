<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleSwitchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_locale_choice_is_saved_in_session_and_applied_to_public_pages(): void
    {
        $this->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Switch to Shqip')
            ->assertSee('Switch to Srpski')
            ->assertSee('Your city.')
            ->assertDontSee('Qyteti yt.');

        $this->get(route('reports.create'))
            ->assertOk()
            ->assertSee('Help make your community better.')
            ->assertSee('Choose a category');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Local change starts with people who care.');

        $this->get(route('how-it-works'))
            ->assertOk()
            ->assertSee('Turn a local concern into shared action.');
    }

    public function test_authenticated_locale_choice_is_saved_to_the_user_profile(): void
    {
        $user = User::factory()->create([
            'preferred_locale' => 'sq',
        ]);

        $this->actingAs($user)
            ->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'sr'])
            ->assertRedirect(route('home'));

        $this->assertSame('sr', $user->fresh()->preferred_locale);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="sr"', false)
            ->assertSee('Vaš grad.');
    }

    public function test_guest_can_switch_to_serbian_and_receive_serbian_page_content(): void
    {
        $this->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'sr'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'sr');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="sr"', false)
            ->assertSee('Vaš grad.')
            ->assertDontSee('Your city.');

        $this->get(route('reports.create'))
            ->assertOk()
            ->assertSee('Pomozite da vaša zajednica bude bolja.')
            ->assertSee('Izaberite kategoriju');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Prijavite se na svoj nalog')
            ->assertDontSee('Sign in to your account');
    }

    public function test_authenticated_preference_takes_priority_over_guest_session_locale(): void
    {
        $user = User::factory()->create([
            'preferred_locale' => 'sq',
        ]);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="sq"', false);
    }

    public function test_unsupported_locale_is_rejected_without_saving_a_preference(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('home'))
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors([
                'locale' => __('ui.validation.locale_invalid'),
            ]);

        $this->assertNull($user->fresh()->preferred_locale);
    }
}
