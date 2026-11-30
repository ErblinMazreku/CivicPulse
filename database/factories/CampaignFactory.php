<?php

namespace Database\Factories;

use App\Enums\VolunteerCategory;
use App\Models\Campaign;
use App\Models\Municipality;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'municipality_id' => Municipality::factory(),
            'report_id' => null,
            'created_by' => User::factory(),
            'category' => VolunteerCategory::CommunitySupport,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
        ];
    }
}
