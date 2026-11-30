<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'actor_id' => User::factory(),
            'action' => 'user.role_changed',
            'target_type' => User::class,
            'target_id' => User::factory(),
            'changes' => [
                'before' => ['role' => 'citizen'],
                'after' => ['role' => 'volunteer'],
            ],
        ];
    }
}
