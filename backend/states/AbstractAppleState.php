<?php

namespace backend\states;

use backend\interfaces\AppleStateInterface;
use backend\models\Apple;
use DomainException;

abstract class AbstractAppleState implements AppleStateInterface
{
    protected Apple $apple;

    public function __construct(Apple $apple)
    {
        $this->apple = $apple;
    }

    public function canFall(): bool
    {
        return false;
    }

    public function canEat(): bool
    {
        return false;
    }

    public function isRotten(): bool
    {
        return false;
    }

    public function eat(float $percent): void
    {
        throw new DomainException('Нельзя съесть яблоко в текущем состоянии: ' . $this->getStatusName());
    }

    public function fall(): void
    {
        throw new DomainException('Нельзя уронить яблоко в текущем состоянии: ' . $this->getStatusName());
    }

    public function checkRotten(): bool
    {
        return false;
    }
}