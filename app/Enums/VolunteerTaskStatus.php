<?php

namespace App\Enums;

enum VolunteerTaskStatus: string
{
    case Open = 'open';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('volunteer.tasks.statuses.'.$this->value);
    }
}
