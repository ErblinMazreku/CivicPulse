<?php

namespace App\Enums;

enum ReportPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Critical = 'critical';

    public function label(): string
    {
        return __('reports.priorities.'.$this->value);
    }
}
