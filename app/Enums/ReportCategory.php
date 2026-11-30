<?php

namespace App\Enums;

enum ReportCategory: string
{
    case Pothole = 'pothole';
    case DamagedRoad = 'damaged_road';
    case Streetlight = 'streetlight';
    case IllegalDumping = 'illegal_dumping';
    case WaterSupply = 'water_supply';
    case DamagedPark = 'damaged_park';
    case TrafficSafety = 'traffic_safety';
    case Other = 'other';

    public function label(): string
    {
        return __('reports.categories.'.$this->value);
    }
}
