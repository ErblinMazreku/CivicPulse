<?php

namespace App\Enums;

enum VolunteerHoursSubmissionStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('volunteer.hours.statuses.'.$this->value);
    }
}
