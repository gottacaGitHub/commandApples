<?php

namespace backend\states;

class RottenState extends AbstractAppleState
{
    public function isRotten(): bool
    {
        return true;
    }

    public function getStatusName(): string
    {
        return 'Гнилое';
    }
}