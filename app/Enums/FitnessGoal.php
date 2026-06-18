<?php

namespace App\Enums;

enum FitnessGoal: string
{
    case Cutting = 'cutting';
    case Bulking = 'bulking';
    case Maintenance = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::Cutting => 'Cutting',
            self::Bulking => 'Bulking',
            self::Maintenance => 'Maintenance',
        };
    }
}
