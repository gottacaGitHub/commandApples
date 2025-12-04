<?php

namespace backend\enums;

enum AppleColor: string
{
    case GREEN = 'green';
    case RED = 'red';
    case YELLOW = 'yellow';
    case PINK = 'pink';
    case PURPLE = 'purple';

    public function getLabel(): string
    {
        return match($this) {
            self::GREEN => 'Зеленое',
            self::RED => 'Красное',
            self::YELLOW => 'Желтое',
            self::PINK => 'Розовое',
            self::PURPLE => 'Фиолетовое',
        };
    }

    public static function random(): self
    {
        $colors = self::cases();
        return $colors[array_rand($colors)];
    }
}