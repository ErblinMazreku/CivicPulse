<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Municipality;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use App\Notifications\PasswordResetNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class AuthenticationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_does_not_offer_a_role_selector(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee(__('auth.register.role_notice'))
            ->assertDontSee('name="role"', false);
    }

    public function test_registration_form_shows_municipalities_in_the_selected_locale(): void
    {
        Municipality::factory()->create([
            'name' => 'Prishtinë',
            'name_en' => 'Pristina',
        ]);
        $this->withSession(['locale' => 'en'])
            ->get(route('register'))
            ->assertOk()
            ->assertSee('name="municipality_id"', false)
            ->assertSee('Pristina');
    }

    public function test_guest_can_open_the_login_form(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee(__('auth.login.title'));
    }

    public function test_local_demo_super_admin_credentials_are_not_rendered_in_testing_environment(): void
    {
        Config::set('services.civicpulse_demo_admin.email', 'demo-admin@example.test');
        Config::set('services.civicpulse_demo_admin.password', 'local-demo-password');

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('demo-admin@example.test')
            ->assertDontSee('local-demo-password')
            ->assertDontSee('data-fill-demo-login', false);
    }

    public function test_guest_can_open_the_password_recovery_form(): void
    {
        $this->get(route('password.request'))->assertOk()
            ->assertSee(__('auth.forgot.title'));
    }

    public function test_guest_can_open_the_password_reset_form(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'reset-token',
            'email' => 'citizen@example.test',
        ]));

        $response->assertOk()
            ->assertSee(__('auth.reset.title'))
            ->assertSee('citizen@example.test');
    }

    public function test_registration_always_assigns_citizen_and_sends_verification_email(): void
    {
        $this->freezeTime();
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Arta Qytetare',
            'email' => 'arta@example.test',
            'password' => 'CivicPulse!Password2026',
            'password_confirmation' => 'CivicPulse!Password2026',
            'role' => UserRole::SuperAdmin->value,
        ]);

        $user = User::query()->where('email', 'arta@example.test')->sole();

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Citizen, $user->role);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, EmailVerificationNotification::class);

        $verificationCode = $this->verificationCodeFromNotification($user);
        $challenge = DB::table('email_verification_codes')
            ->where('user_id', $user->getKey())
            ->first();

        $this->assertTrue(Hash::check($verificationCode, $challenge->code_hash));
        $this->assertSame(now()->addMinutes(10)->toDateTimeString(), Carbon::parse($challenge->expires_at)->toDateTimeString());

        $this->actingAs($user)
            ->post(route('verification.code.verify'), ['code' => $verificationCode])
            ->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertDatabaseMissing('email_verification_codes', ['user_id' => $user->getKey()]);
    }

    public function test_registration_can_save_a_selected_municipality(): void
    {
        Notification::fake();
        $municipality = Municipality::factory()->create(['name' => 'Prizren']);

        $this->post(route('register.store'), [
            'name' => 'Arta Qytetare',
            'email' => 'arta@example.test',
            'municipality_id' => $municipality->id,
            'password' => 'CivicPulse!Password2026',
            'password_confirmation' => 'CivicPulse!Password2026',
        ])->assertRedirect(route('verification.notice'));

        $user = User::query()->where('email', 'arta@example.test')->sole();

        $this->assertSame($municipality->id, $user->municipality_id);
    }

    public function test_registration_keeps_the_user_signed_in_when_email_delivery_fails(): void
    {
        Notification::fake();
        Event::listen(Registered::class, static function (): never {
            throw new TransportException('SMTP connection failed.');
        });

        $response = $this->post(route('register.store'), [
            'name' => 'Arta Qytetare',
            'email' => 'arta@example.test',
            'password' => 'CivicPulse!Password2026',
            'password_confirmation' => 'CivicPulse!Password2026',
        ]);

        $user = User::query()->where('email', 'arta@example.test')->sole();

        $response->assertRedirect(route('verification.notice'))
            ->assertSessionHasErrors([
                'email' => __('auth.verification.delivery_failed'),
            ]);
        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->email_verified_at);
    }

    public function test_registration_refuses_to_log_verification_codes(): void
    {
        Notification::fake();
        Config::set('mail.default', 'log');

        $this->post(route('register.store'), [
            'name' => 'Qytetar i Ri',
            'email' => 'no-log@example.test',
            'password' => 'CivicPulse!Password2026',
            'password_confirmation' => 'CivicPulse!Password2026',
        ])->assertRedirect(route('verification.notice'))
            ->assertSessionHasErrors([
                'email' => __('auth.verification.delivery_failed'),
            ]);

        $user = User::query()->where('email', 'no-log@example.test')->sole();

        $this->assertDatabaseMissing('email_verification_codes', ['user_id' => $user->getKey()]);
    }

    public function test_registration_rejects_passwords_shorter_than_twelve_characters(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Qytetar i Ri',
            'email' => 'short-password@example.test',
            'password' => 'shortpass',
            'password_confirmation' => 'shortpass',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'password' => __('auth.validation.password_minimum'),
            ]);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_can_sign_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'citizen@example.test',
            'password' => 'CivicPulse!Password2026',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'citizen@example.test',
            'password' => 'CivicPulse!Password2026',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_super_admin_dashboard_redirects_to_administration(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirectToRoute('admin.dashboard');
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        User::factory()->create([
            'email' => 'citizen@example.test',
            'password' => 'CivicPulse!Password2026',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'citizen@example.test',
            'password' => 'incorrect-password',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_sign_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_signed_verification_link_marks_the_email_verified(): void
    {
        $user = User::factory()->unverified()->create();
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ],
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect(route('dashboard'));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_user_can_open_the_verification_notice(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get(route('verification.notice'))
            ->assertOk()
            ->assertSee(__('auth.verification.title'))
            ->assertSee('name="code"', false);
    }

    public function test_unverified_user_can_resend_the_verification_code(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status', __('auth.verification.code_sent'));

        Notification::assertSentTo($user, EmailVerificationNotification::class);
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $user->getKey()]);
    }

    public function test_verification_rejects_a_code_after_five_incorrect_attempts(): void
    {
        $user = User::factory()->unverified()->create();
        $this->createEmailVerificationCode($user, '123456', now()->addMinutes(10), now()->subMinute());

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->actingAs($user)
                ->post(route('verification.code.verify'), ['code' => '654321'])
                ->assertSessionHasErrors([
                    'code' => __('auth.verification.code_invalid'),
                ]);
        }

        $this->assertDatabaseHas('email_verification_codes', [
            'user_id' => $user->getKey(),
            'attempts' => 5,
        ]);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_verification_rejects_an_expired_code(): void
    {
        $user = User::factory()->unverified()->create();
        $this->createEmailVerificationCode($user, '123456', now()->subSecond(), now()->subMinutes(11));

        $this->actingAs($user)
            ->post(route('verification.code.verify'), ['code' => '123456'])
            ->assertSessionHasErrors([
                'code' => __('auth.verification.code_invalid'),
            ]);

        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertDatabaseMissing('email_verification_codes', ['user_id' => $user->getKey()]);
    }

    public function test_verification_rejects_a_code_with_the_wrong_length(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.code.verify'), ['code' => '12345'])
            ->assertSessionHasErrors([
                'code' => __('auth.validation.verification_code_invalid'),
            ]);

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_resend_is_throttled_for_one_minute_per_user(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        $this->createEmailVerificationCode($user, '123456', now()->addMinutes(10), now()->subSeconds(30));

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHasErrors([
                'email' => __('auth.verification.resend_throttled'),
            ]);

        Notification::assertNotSentTo($user, EmailVerificationNotification::class);
    }

    public function test_resend_after_cooldown_replaces_the_existing_code(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        $this->createEmailVerificationCode($user, '123456', now()->addMinutes(10), now()->subSeconds(61), 3);
        $oldCodeHash = DB::table('email_verification_codes')
            ->where('user_id', $user->getKey())
            ->value('code_hash');

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status', __('auth.verification.code_sent'));

        $newChallenge = DB::table('email_verification_codes')
            ->where('user_id', $user->getKey())
            ->first();

        $this->assertNotSame($oldCodeHash, $newChallenge->code_hash);
        $this->assertSame(0, (int) $newChallenge->attempts);
        Notification::assertSentTo($user, EmailVerificationNotification::class);

        $this->actingAs($user)
            ->post(route('verification.code.verify'), ['code' => '123456'])
            ->assertSessionHasErrors([
                'code' => __('auth.verification.code_invalid'),
            ]);
    }

    public function test_registered_email_receives_a_password_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect()
            ->assertSessionHas('status', __('auth.password_reset_link_sent'));
        Notification::assertSentTo($user, PasswordResetNotification::class);
    }

    public function test_unknown_email_receives_the_same_password_reset_confirmation(): void
    {
        $response = $this->post(route('password.email'), [
            'email' => 'unknown@example.test',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('status', __('auth.password_reset_link_sent'));
    }

    public function test_valid_reset_token_updates_the_user_password(): void
    {
        $user = User::factory()->create([
            'password' => 'CivicPulse!Password2026',
        ]);
        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewCivicPulse!Password2027',
            'password_confirmation' => 'NewCivicPulse!Password2027',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('status', __('auth.password_reset_complete'));
        $this->assertTrue(Hash::check('NewCivicPulse!Password2027', $user->fresh()->password));
    }

    public function test_unverified_user_is_redirected_from_the_dashboard_to_email_verification(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('verification.notice'));
    }

    public function test_verified_citizen_can_view_their_role_specific_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee(__('auth.dashboard.greeting', ['name' => $user->name]))
            ->assertSee(__('auth.roles.citizen'))
            ->assertSee(__('auth.dashboard_roles.citizen'));
    }

    private function verificationCodeFromNotification(User $user): string
    {
        $notification = Notification::sent($user, EmailVerificationNotification::class)->first();
        $this->assertInstanceOf(EmailVerificationNotification::class, $notification);

        foreach ($notification->toMail($user)->introLines as $line) {
            if (preg_match('/\b(\d{6})\b/', $line, $matches) === 1) {
                return $matches[1];
            }
        }

        $this->fail('The verification email did not contain a six-digit code.');
    }

    private function createEmailVerificationCode(
        User $user,
        string $code,
        Carbon $expiresAt,
        Carbon $lastSentAt,
        int $attempts = 0,
    ): void {
        DB::table('email_verification_codes')->insert([
            'user_id' => $user->getKey(),
            'code_hash' => Hash::make($code),
            'expires_at' => $expiresAt,
            'attempts' => $attempts,
            'last_sent_at' => $lastSentAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
