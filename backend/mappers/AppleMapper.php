<?php

namespace backend\mappers;

use backend\models\Apple;
use backend\dto\AppleDto;

class AppleMapper
{
    /**
     * Преобразовать модель в DTO
     * @param Apple $apple
     * @return AppleDto
     */
    public static function toDto(Apple $apple): AppleDto
    {
        $dto = new AppleDto();
        $dto->id = $apple->id;
        $dto->color = $apple->color;
        $dto->colorLabel = $apple->getDisplayColor();
        $dto->createdAt = $apple->created_at;
        $dto->fellAt = $apple->fell_at;
        $dto->status = $apple->status;
        $dto->statusName = $apple->getStatusName();
        $dto->statusClass = $apple->getStatusClass();
        $dto->eatenPercent = $apple->eaten_percent;
        $dto->size = $apple->size;
        $dto->isDeleted = $apple->is_deleted;
        $dto->updatedAt = $apple->updated_at;
        $dto->version = $apple->version;
        $dto->canEat = $apple->getCanEat();
        $dto->canFall = $apple->getCanFall();
        $dto->isRotten = $apple->getIsRotten();
        $dto->timeOnGroundFormatted = $apple->getTimeOnGroundFormatted();
        $dto->timeUntilRotten = $apple->getTimeUntilRotten();

        return $dto;
    }

    /**
     * Преобразовать массив моделей в массив DTO
     * @param Apple[] $apples
     * @return AppleDto[]
     */
    public static function toDtoArray(array $apples): array
    {
        return array_map(function (Apple $apple) {
            return self::toDto($apple);
        }, $apples);
    }

    /**
     * Преобразовать DTO в массив для API
     * @param AppleDto $dto
     * @return array
     */
    public static function toApiArray(AppleDto $dto): array
    {
        $data = $dto->toArray();

        $data['createdAtFormatted'] = $dto->createdAt ? date('Y-m-d H:i:s', $dto->createdAt) : null;
        $data['fellAtFormatted'] = $dto->fellAt ? date('Y-m-d H:i:s', $dto->fellAt) : null;
        $data['updatedAtFormatted'] = $dto->updatedAt ? date('Y-m-d H:i:s', $dto->updatedAt) : null;

        if ($dto->fellAt && !$dto->isRotten && $dto->timeUntilRotten !== null) {
            $passedTime = time() - $dto->fellAt;
            $totalRottenTime = 5 * 3600; // 5 часов
            $data['rottenProgress'] = min(100, round(($passedTime / $totalRottenTime) * 100, 2));
        } else {
            $data['rottenProgress'] = $dto->isRotten ? 100 : 0;
        }

        return $data;
    }
}