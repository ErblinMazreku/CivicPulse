<?php

namespace App\Enums;

enum OrganizationMembershipStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Suspended = 'suspended';
    case Removed = 'removed';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('organizations.membership_statuses.'.$this->value);
    }
}
