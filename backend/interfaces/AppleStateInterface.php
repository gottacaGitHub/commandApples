<?php

namespace backend\interfaces;

interface AppleStateInterface
{
    public function canEat(): bool;
    public function canFall(): bool;
    public function isRotten(): bool;
    public function eat(float $percent): void;
    public function fall(): void;
    public function checkRotten(): bool;
    public function getStatusName(): string;
}