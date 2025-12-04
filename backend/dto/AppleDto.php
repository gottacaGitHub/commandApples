<?php

namespace backend\dto;

class AppleDto
{
    public int $id;
    public string $color;
    public string $colorLabel;
    public int $createdAt;
    public ?int $fellAt = null;
    public int $status;
    public string $statusName;
    public string $statusClass;
    public float $eatenPercent;
    public float $size;
    public bool $isDeleted;
    public int $updatedAt;
    public int $version;

    public bool $canEat;
    public bool $canFall;
    public bool $isRotten;
    public ?string $timeOnGroundFormatted = null;
    public ?int $timeUntilRotten = null;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'color' => $this->color,
            'colorLabel' => $this->colorLabel,
            'createdAt' => $this->createdAt,
            'fellAt' => $this->fellAt,
            'status' => $this->status,
            'statusName' => $this->statusName,
            'statusClass' => $this->statusClass,
            'eatenPercent' => $this->eatenPercent,
            'size' => $this->size,
            'isDeleted' => $this->isDeleted,
            'canEat' => $this->canEat,
            'canFall' => $this->canFall,
            'isRotten' => $this->isRotten,
            'timeOnGroundFormatted' => $this->timeOnGroundFormatted,
            'timeUntilRotten' => $this->timeUntilRotten,
            'updatedAt' => $this->updatedAt,
            'version' => $this->version,
        ];
    }
}