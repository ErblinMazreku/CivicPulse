<?php

namespace App\Enums;

enum VolunteerCategory: string
{
    case CommunitySupport = 'community_support';
    case GroceryDelivery = 'grocery_delivery';
    case MedicinePickup = 'medicine_pickup';
    case Transportation = 'transportation';
    case Education = 'education';
    case ElderlyCare = 'elderly_care';
    case HumanitarianSupport = 'humanitarian_support';
    case CommunityCleanup = 'community_cleanup';

    public function label(): string
    {
        return __('volunteer.categories.'.$this->value);
    }
}
