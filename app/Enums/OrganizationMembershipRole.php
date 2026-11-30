<?php

namespace App\Enums;

enum OrganizationMembershipRole: string
{
    case Admin = 'admin';
    case Member = 'member';
    case Volunteer = 'volunteer';

    public function label(): string
    {
        return __('organizations.membership_roles.'.$this->value);
    }
}
