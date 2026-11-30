<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\VolunteerProfileStatus;
use App\Models\Municipality;
use App\Models\User;
use App\Models\VolunteerProfile;
use App\Models\VolunteerSkill;
use Database\Seeders\VolunteerSkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_user_can_submit_profile_with_skills_service_areas_and_weekly_availability(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $municipality = Municipality::factory()->create(['name' => 'Prizren']);
        $skill = VolunteerSkill::query()->where('slug', 'education')->sole();
        $payload = $this->profilePayload($municipality->getKey(), $skill->getKey());
        $payload['user_id'] = $otherUser->getKey();
        $payload['status'] = VolunteerProfileStatus::Verified->value;
        $payload['reviewed_by'] = $otherUser->getKey();

        $this->actingAs($user)
            ->get(route('volunteer.profile'))
            ->assertOk()
            ->assertSee(__('volunteer.profile.title'))
            ->assertSee(__('volunteer.skills.catalog_title'));

        $this->actingAs($user)
            ->post(route('volunteer.profile.store'), $payload)
            ->assertRedirectToRoute('volunteer.profile');

        $profile = VolunteerProfile::query()->where('user_id', $user->getKey())->sole();

        $this->assertSame(VolunteerProfileStatus::Pending, $profile->status);
        $this->assertSame($user->getKey(), $profile->user_id);
        $this->assertNull($profile->reviewed_by);
        $this->assertSame(UserRole::Citizen, $user->fresh()->role);
        $this->assertSame([$municipality->getKey()], $profile->municipalities()->pluck('municipalities.id')->all());
        $this->assertSame([$skill->getKey()], $profile->skills()->pluck('volunteer_skills.id')->all());
        $this->assertSame(['community_support'], $profile->service_categories);
        $this->assertSame(['First aid', 'Event setup'], $profile->custom_skills);
        $this->assertDatabaseHas('volunteer_profile_availabilities', [
            'volunteer_profile_id' => $profile->getKey(),
            'day_of_week' => 1,
        ]);
        $availability = $profile->availabilitySlots()->sole();
        $this->assertSame('09:00', substr((string) $availability->start_time, 0, 5));
        $this->assertSame('12:00', substr((string) $availability->end_time, 0, 5));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->getKey(),
            'action' => 'volunteer.profile_created',
            'target_type' => VolunteerProfile::class,
            'target_id' => $profile->getKey(),
        ]);
    }

    public function test_changes_to_verified_profile_return_it_to_pending_review(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        $user = User::factory()->create();
        $reviewer = User::factory()->create();
        $profile = VolunteerProfile::factory()->for($user)->create([
            'bio' => 'Previous introduction',
            'contact_phone' => '+38344111222',
            'custom_skills' => ['First aid'],
            'status' => VolunteerProfileStatus::Verified,
            'reviewed_by' => $reviewer->getKey(),
            'reviewed_at' => now()->subDay(),
        ]);
        $oldMunicipality = Municipality::factory()->create(['name' => 'Peja']);
        $newMunicipality = Municipality::factory()->create(['name' => 'Prishtina']);
        $profile->municipalities()->attach($oldMunicipality);
        $skill = VolunteerSkill::query()->where('slug', 'transport')->sole();
        $profile->skills()->attach($skill);
        $profile->availabilitySlots()->create([
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '12:00',
        ]);
        $payload = $this->profilePayload($newMunicipality->getKey(), $skill->getKey());

        $this->actingAs($user)
            ->put(route('volunteer.profile.update'), $payload)
            ->assertRedirectToRoute('volunteer.profile');

        $this->assertDatabaseHas('volunteer_profiles', [
            'id' => $profile->getKey(),
            'bio' => 'Aftësi dhe përvojë në shërbimin komunitar.',
            'status' => VolunteerProfileStatus::Pending->value,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);
        $this->assertSame([$newMunicipality->getKey()], $profile->fresh()->municipalities()->pluck('municipalities.id')->all());
        $this->assertDatabaseHas('volunteer_profile_availabilities', [
            'volunteer_profile_id' => $profile->getKey(),
            'day_of_week' => 1,
        ]);
        $availability = $profile->availabilitySlots()->sole();
        $this->assertSame('09:00', substr((string) $availability->start_time, 0, 5));
        $this->assertSame('12:00', substr((string) $availability->end_time, 0, 5));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->getKey(),
            'action' => 'volunteer.profile_updated',
            'target_id' => $profile->getKey(),
        ]);
    }

    public function test_unchanged_verified_profile_does_not_require_review_again(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        $user = User::factory()->create();
        $profile = VolunteerProfile::factory()->for($user)->create([
            'bio' => 'Aftësi dhe përvojë në shërbimin komunitar.',
            'contact_phone' => '+38344123456',
            'custom_skills' => ['First aid', 'Event setup'],
            'status' => VolunteerProfileStatus::Verified,
        ]);
        $municipality = Municipality::factory()->create();
        $profile->municipalities()->attach($municipality);
        $skill = VolunteerSkill::query()->where('slug', 'education')->sole();
        $profile->skills()->attach($skill);
        $profile->availabilitySlots()->create([
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '12:00',
        ]);

        $this->actingAs($user)
            ->put(route('volunteer.profile.update'), $this->profilePayload($municipality->getKey(), $skill->getKey()))
            ->assertRedirectToRoute('volunteer.profile');

        $this->assertSame(VolunteerProfileStatus::Verified, $profile->fresh()->status);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_changing_only_service_categories_returns_verified_profile_to_review(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        $user = User::factory()->create();
        $municipality = Municipality::factory()->create();
        $skill = VolunteerSkill::query()->where('slug', 'education')->sole();
        $profile = VolunteerProfile::factory()->for($user)->create([
            'service_categories' => ['community_support'],
            'status' => VolunteerProfileStatus::Verified,
        ]);
        $profile->municipalities()->attach($municipality);
        $profile->skills()->attach($skill);
        $profile->availabilitySlots()->create([
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '12:00',
        ]);
        $payload = $this->profilePayload($municipality->getKey(), $skill->getKey());
        $payload['service_categories'] = ['grocery_delivery'];

        $this->actingAs($user)
            ->put(route('volunteer.profile.update'), $payload)
            ->assertRedirectToRoute('volunteer.profile');

        $this->assertSame(VolunteerProfileStatus::Pending, $profile->fresh()->status);
        $this->assertSame(['grocery_delivery'], $profile->fresh()->service_categories);
    }

    public function test_invalid_service_area_custom_skill_and_availability_are_rejected(): void
    {
        $this->seed(VolunteerSkillSeeder::class);
        $user = User::factory()->create();
        $municipality = Municipality::factory()->create();
        $skill = VolunteerSkill::query()->where('slug', 'education')->sole();
        $payload = $this->profilePayload($municipality->getKey(), $skill->getKey());
        $payload['municipality_ids'] = [999999];
        $payload['service_categories'] = [];
        $payload['custom_skills'] = "First aid\nfirst aid";
        $payload['availability'][1]['start_time'] = '17:00';
        $payload['availability'][1]['end_time'] = '09:00';

        $this->actingAs($user)
            ->post(route('volunteer.profile.store'), $payload)
            ->assertSessionHasErrors([
                'municipality_ids.0' => __('volunteer.validation.service_area_invalid'),
                'service_categories' => __('volunteer.validation.service_category_required'),
                'custom_skills' => __('volunteer.validation.custom_skill_duplicate'),
                'availability.1.end_time' => __('volunteer.validation.end_time_after_start'),
            ]);

        $this->assertDatabaseCount('volunteer_profiles', 0);
        $this->assertDatabaseCount('volunteer_profile_availabilities', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_suspended_profile_is_read_only_for_its_owner(): void
    {
        $user = User::factory()->create();
        $profile = VolunteerProfile::factory()->for($user)->create([
            'status' => VolunteerProfileStatus::Suspended,
        ]);

        $this->actingAs($user)
            ->get(route('volunteer.profile'))
            ->assertOk()
            ->assertSee(__('volunteer.profile.suspended_notice'))
            ->assertDontSee('name="bio"');

        $this->put(route('volunteer.profile.update'), $this->profilePayload(
            Municipality::factory()->create()->getKey(),
            VolunteerSkill::factory()->create()->getKey(),
        ))->assertForbidden();

        $this->assertSame(VolunteerProfileStatus::Suspended, $profile->fresh()->status);
    }

    public function test_guests_and_unverified_users_cannot_open_volunteer_profile_form(): void
    {
        $this->get(route('volunteer.profile'))->assertRedirectToRoute('login');

        $this->actingAs(User::factory()->unverified()->create())
            ->get(route('volunteer.profile'))
            ->assertRedirectToRoute('verification.notice');
    }

    /**
     * @return array<string, mixed>
     */
    private function profilePayload(int $municipalityId, int $skillId): array
    {
        $availability = [];

        for ($day = 1; $day <= 7; $day++) {
            $availability[$day] = [
                'day_of_week' => $day,
                'start_time' => $day === 1 ? '09:00' : null,
                'end_time' => $day === 1 ? '12:00' : null,
            ];
        }

        return [
            'bio' => 'Aftësi dhe përvojë në shërbimin komunitar.',
            'contact_phone' => '+38344123456',
            'municipality_ids' => [$municipalityId],
            'skill_ids' => [$skillId],
            'service_categories' => ['community_support'],
            'custom_skills' => "First aid\nEvent setup",
            'availability' => $availability,
        ];
    }
}
