<?php

namespace Database\Seeders;

use App\Models\VolunteerSkill;
use Illuminate\Database\Seeder;

class VolunteerSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'community_support',
            'education',
            'elderly_care',
            'event_support',
            'first_aid',
            'grocery_delivery',
            'medicine_pickup',
            'park_cleanup',
            'translation',
            'transport',
        ] as $slug) {
            VolunteerSkill::query()->firstOrCreate(
                ['slug' => $slug],
                ['is_active' => true],
            );
        }
    }
}
