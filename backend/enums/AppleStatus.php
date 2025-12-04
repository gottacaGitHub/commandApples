<?php

namespace backend\enums;

use InvalidArgumentException;

enum AppleStatus: int
{
    case ON_TREE = 1;
    case ON_GROUND = 2;
    case ROTTEN = 3;

    public function getLabel(): string
    {
        return match($this) {
            self::ON_TREE => 'На дереве',
            self::ON_GROUND => 'На земле',
            self::ROTTEN => 'Гнилое',
        };
    }

    public static function fromInt(int $value): self
    {
        return match($value) {
            1 => self::ON_TREE,
            2 => self::ON_GROUND,
            3 => self::ROTTEN,
            default => throw new InvalidArgumentException("Неизвестный статус: {$value}"),
        };
    }
}