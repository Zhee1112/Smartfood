<?php

namespace App\Enums;

enum MealTime: string
{
    case Breakfast = 'breakfast';
    case Lunch = 'lunch';
    case Dinner = 'dinner';
    case Snack = 'snack';

    public function label(): string
    {
        return match ($this) {
            self::Breakfast => 'Sarapan',
            self::Lunch => 'Makan Siang',
            self::Dinner => 'Makan Malam',
            self::Snack => 'Snack',
        };
    }
}
