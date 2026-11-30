<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_from_profile_settings(): void
    {
        $response = $this->get(route('profile.edit'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_open_profile_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk()
            ->assertSee(__('auth.profile.title'))
            ->assertSee(__('auth.profile.notifications_title'));
    }

    public function test_profile_update_changes_contact_details_without_changing_role(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'name' => 'Qytetar i Vjetër',
            'email' => 'old@example.test',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Qytetar i Ri',
            'email' => 'new@example.test',
            'role' => UserRole::SuperAdmin->value,
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Qytetar i Ri',
            'email' => 'new@example.test',
            'role' => UserRole::Citizen->value,
            'email_verified_at' => null,
        ]);
        Notification::assertSentTo($user->fresh(), EmailVerificationNotification::class);
    }

    public function test_user_can_change_password_with_their_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'CivicPulse!Password2026',
        ]);

        $response = $this->actingAs($user)->patch(route('profile.password.update'), [
            'current_password' => 'CivicPulse!Password2026',
            'password' => 'NewCivicPulse!Password2027',
            'password_confirmation' => 'NewCivicPulse!Password2027',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertTrue(Hash::check('NewCivicPulse!Password2027', $user->fresh()->password));
    }

    public function test_password_is_unchanged_when_current_password_is_incorrect(): void
    {
        $user = User::factory()->create([
            'password' => 'CivicPulse!Password2026',
        ]);

        $response = $this->actingAs($user)->from(route('profile.edit'))
            ->patch(route('profile.password.update'), [
                'current_password' => 'incorrect-password',
                'password' => 'NewCivicPulse!Password2027',
                'password_confirmation' => 'NewCivicPulse!Password2027',
            ]);

        $response->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('CivicPulse!Password2026', $user->fresh()->password));
    }

    public function test_user_can_update_notification_preferences(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.notifications.update'), [
            'email_notifications' => '0',
            'in_app_notifications' => '1',
            'role' => UserRole::SuperAdmin->value,
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email_notifications' => false,
            'in_app_notifications' => true,
            'role' => UserRole::Citizen->value,
        ]);
    }
}
