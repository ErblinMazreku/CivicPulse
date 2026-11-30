<?php

namespace App\Models;

use Database\Factories\VolunteerSkillFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'is_active'])]
class VolunteerSkill extends Model
{
    /** @use HasFactory<VolunteerSkillFactory> */
    use HasFactory;

    public function profiles(): BelongsToMany
    {
        return $this->belongsToMany(VolunteerProfile::class, 'volunteer_profile_skill')
            ->withTimestamps();
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(VolunteerTask::class, 'volunteer_task_skill')
            ->withTimestamps();
    }

    public function label(): string
    {
        return __('volunteer.skills.catalog.'.$this->slug);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
