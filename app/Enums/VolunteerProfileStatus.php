<?php

namespace App\Enums;

enum VolunteerProfileStatus: string
{
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';
    case Suspended = 'suspended';

    public function label(): string
    {
        return __('volunteer.statuses.'.$this->value);
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Verified, self::Rejected],
            self::Verified => [self::Suspended],
            self::Suspended => [self::Verified, self::Rejected],
            self::Rejected => [],
        };
    }
}
