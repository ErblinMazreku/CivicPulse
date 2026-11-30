<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case MunicipalityAdmin = 'municipality_admin';
    case OrganizationAdmin = 'organization_admin';
    case Volunteer = 'volunteer';
    case Citizen = 'citizen';

    public function label(): string
    {
        return __('auth.roles.'.$this->value);
    }

    public function dashboardDescription(): string
    {
        return __('auth.dashboard_roles.'.$this->value);
    }
}
