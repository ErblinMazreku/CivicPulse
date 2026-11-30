<?php

namespace App\Models;

use Database\Factories\VolunteerProfileAvailabilityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property int $day_of_week */
class VolunteerProfileAvailability extends Model
{
    /** @use HasFactory<VolunteerProfileAvailabilityFactory> */
    use HasFactory;

    protected $fillable = [
        'volunteer_profile_id',
        'day_of_week',
        'start_time',
        'end_time',
    ];

    public function volunteerProfile(): BelongsTo
    {
        return $this->belongsTo(VolunteerProfile::class);
    }
}
