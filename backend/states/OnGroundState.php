<?php

namespace backend\states;

use backend\models\Apple;
use backend\enums\AppleStatus;
use DomainException;
use InvalidArgumentException;

class OnGroundState extends AbstractAppleState
{
    public function canEat(): bool
    {
        return !$this->checkRotten();
    }

    public function eat(float $percent): void
    {
        if (!$this->canEat()) {
            throw new DomainException('Нельзя съесть гнилое яблоко');
        }

        if ($percent <= 0) {
            throw new InvalidArgumentException('Процент должен быть больше 0');
        }

        $newEatenPercent = $this->apple->eaten_percent + $percent;
        $newSize = $this->apple->size - ($percent / 100);

        if ($newSize <= 0) {
            $this->apple->size = 0;
            $this->apple->eaten_percent = 100;
            $this->apple->is_deleted = true;
        } else {
            $this->apple->size = $newSize;
            $this->apple->eaten_percent = $newEatenPercent;
        }
    }

    public function checkRotten(): bool
    {
        if ($this->apple->fell_at === null) {
            return false;
        }

        $timeOnGround = time() - $this->apple->fell_at;
        $isRotten = $timeOnGround >= Apple::ROTTEN_TIME;

        if ($isRotten) {
            $this->apple->setStatusEnum(AppleStatus::ROTTEN);
        }

        return $isRotten;
    }

    public function getStatusName(): string
    {
        return $this->checkRotten() ? 'Гнилое' : 'На земле';
    }
}