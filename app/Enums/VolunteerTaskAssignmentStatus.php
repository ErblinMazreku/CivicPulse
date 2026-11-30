<?php

namespace App\Enums;

enum VolunteerTaskAssignmentStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case HoursSubmitted = 'hours_submitted';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('volunteer.assignments.statuses.'.$this->value);
    }

    /**
     * @return list<string>
     */
    public static function workloadValues(): array
    {
        return [
            self::Pending->value,
            self::Accepted->value,
            self::HoursSubmitted->value,
        ];
    }
}
