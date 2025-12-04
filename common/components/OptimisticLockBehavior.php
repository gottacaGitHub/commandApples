<?php

namespace common\components;

use yii\base\Behavior;
use yii\db\BaseActiveRecord;
use yii\db\StaleObjectException;

/**
 * Поведение для оптимистичной блокировки
 */
class OptimisticLockBehavior extends Behavior
{
    /**
     * @var string имя атрибута версии
     */
    public string $attribute = 'version';

    /**
     * {@inheritdoc}
     */
    public function events(): array
    {
        return [
            BaseActiveRecord::EVENT_BEFORE_UPDATE => 'beforeUpdate',
        ];
    }

    /**
     * Проверка версии перед обновлением
     * @throws StaleObjectException
     */
    public function beforeUpdate($event): void
    {
        $owner = $this->owner;
        $modelClass = get_class($owner);

        if ($owner->getIsNewRecord()) {
            return;
        }

        $attributes = $owner->getDirtyAttributes();
        if (empty($attributes)) {
            return;
        }

        $currentVersion = $owner->getOldAttribute($this->attribute);

        $owner->{$this->attribute} = $currentVersion + 1;

        $condition = [
            $owner->primaryKey()[0] => $owner->getOldPrimaryKey(),
            $this->attribute => $currentVersion,
        ];

        $rows = $modelClass::updateAll(
            array_merge($attributes, [$this->attribute => $owner->{$this->attribute}]),
            $condition
        );

        if ($rows === 0) {
            throw new StaleObjectException('Объект был изменен другим пользователем.');
        }

        $event->isValid = false;
    }
}