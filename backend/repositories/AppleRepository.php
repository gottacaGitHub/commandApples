<?php

namespace backend\repositories;

use backend\models\Apple;
use backend\enums\AppleStatus;
use yii\data\ActiveDataProvider;
use yii\db\Exception;

class AppleRepository
{
    /**
     * Найти яблоко по ID
     * @param int $id
     * @return Apple|null
     */
    public function findById(int $id): ?Apple
    {
        return Apple::find()
            ->andWhere(['id' => $id])
            ->andWhere(['is_deleted' => false])
            ->one();
    }

    /**
     * Получить все активные яблоки
     * @return Apple[]
     */
    public function findAllActive(): array
    {
        return Apple::find()
            ->where(['is_deleted' => false])
            ->orderBy(['id' => SORT_DESC])
            ->all();
    }

    /**
     * Создать яблоко из DTO
     * @param Apple $apple
     * @return bool
     * @throws Exception
     */
    public function save(Apple $apple): bool
    {
        return $apple->save();
    }

    /**
     * Удалить яблоко (мягкое удаление)
     * @param Apple $apple
     * @return bool
     * @throws Exception
     */
    public function delete(Apple $apple): bool
    {
        $apple->is_deleted = true;
        return $apple->save();
    }

    /**
     * Получить статистику по яблокам
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total' => Apple::find()->where(['is_deleted' => false])->count(),
            'onTree' => Apple::find()->where(['status' => AppleStatus::ON_TREE->value, 'is_deleted' => false])->count(),
            'onGround' => Apple::find()->where(['status' => AppleStatus::ON_GROUND->value, 'is_deleted' => false])->count(),
            'rotten' => Apple::find()->where(['status' => AppleStatus::ROTTEN->value, 'is_deleted' => false])->count(),
        ];
    }

    /**
     * Получить DataProvider для виджетов
     * @return ActiveDataProvider
     */
    public function getDataProvider(): ActiveDataProvider
    {
        return new ActiveDataProvider([
            'query' => Apple::find()->where(['is_deleted' => false]),
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
    }
}