<?php

namespace backend\services;

use backend\repositories\AppleRepository;
use backend\mappers\AppleMapper;
use backend\models\Apple;
use backend\dto\AppleDto;
use DomainException;
use Exception;
use InvalidArgumentException;
use RuntimeException;
use yii\db\StaleObjectException;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

class AppleService
{
    private AppleRepository $repository;
    private AppleMapper $mapper;

    public function __construct(AppleRepository $repository, AppleMapper $mapper)
    {
        $this->repository = $repository;
        $this->mapper = $mapper;
    }

    /**
     * Создать случайное яблоко
     * @return AppleDto
     * @throws Exception
     */
    public function createRandomApple(): AppleDto
    {
        $apple = Apple::createRandom();

        if (!$this->repository->save($apple)) {
            throw new RuntimeException('Не удалось создать яблоко');
        }

        return $this->mapper->toDto($apple);
    }

    /**
     * Создать несколько случайных яблок
     * @param int $count
     * @return AppleDto[]
     * @throws Exception
     */
    public function createRandomApples(int $count): array
    {
        $result = [];

        for ($i = 0; $i < $count; $i++) {
            $result[] = $this->createRandomApple();
        }

        return $result;
    }

    /**
     * Получить все активные яблоки
     * @return AppleDto[]
     */
    public function getAllApples(): array
    {
        $apples = $this->repository->findAllActive();
        return $this->mapper->toDtoArray($apples);
    }

    /**
     * Получить яблоко по ID
     * @param int $id
     * @return AppleDto
     * @throws NotFoundHttpException
     */
    public function getAppleById(int $id): AppleDto
    {
        $apple = $this->repository->findById($id);

        if (!$apple) {
            throw new NotFoundHttpException('Яблоко не найдено');
        }

        return $this->mapper->toDto($apple);
    }

    /**
     * Уронить яблоко
     * @param int $id
     * @return AppleDto
     * @throws BadRequestHttpException
     * @throws NotFoundHttpException|\yii\db\Exception
     */
    public function fallApple(int $id): AppleDto
    {
        $apple = $this->repository->findById($id);

        if (!$apple) {
            throw new NotFoundHttpException('Яблоко не найдено');
        }

        if (!$apple->getCanFall()) {
            throw new BadRequestHttpException('Это яблоко нельзя уронить');
        }

        try {
            $apple->fallToGround();
        } catch (StaleObjectException $e) {
            throw new BadRequestHttpException('Яблоко было изменено другим пользователем. Попробуйте еще раз.');
        } catch (DomainException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        return $this->mapper->toDto($apple);
    }

    /**
     * Откусить яблоко
     * @param int $id
     * @param float $percent
     * @return AppleDto
     * @throws BadRequestHttpException
     * @throws NotFoundHttpException|\yii\db\Exception
     */
    public function eatApple(int $id, float $percent): AppleDto
    {
        if ($percent <= 0) {
            throw new BadRequestHttpException('Процент должен быть больше 0');
        }

        if ($percent > 100) {
            throw new BadRequestHttpException('Процент не может быть больше 100');
        }

        $apple = $this->repository->findById($id);

        if (!$apple) {
            throw new NotFoundHttpException('Яблоко не найдено');
        }

        if (!$apple->getCanEat()) {
            throw new BadRequestHttpException('Это яблоко нельзя съесть');
        }

        try {
            $apple->eat($percent);
        } catch (StaleObjectException $e) {
            throw new BadRequestHttpException('Яблоко было изменено другим пользователем. Попробуйте еще раз.');
        } catch (InvalidArgumentException|\DomainException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        return $this->mapper->toDto($apple);
    }

    /**
     * Удалить яблоко (мягкое удаление)
     * @param int $id
     * @return bool
     * @throws NotFoundHttpException|\yii\db\Exception
     */
    public function deleteApple(int $id): bool
    {
        $apple = $this->repository->findById($id);

        if (!$apple) {
            throw new NotFoundHttpException('Яблоко не найдено');
        }

        return $this->repository->delete($apple);
    }

    /**
     * Проверить гниение всех яблок
     * @return int Количество изменившихся яблок
     * @throws \yii\db\Exception
     */
    public function checkAllForRotten(): int
    {
        $apples = $this->repository->findAllActive();
        $changed = 0;

        foreach ($apples as $apple) {
            if ($apple->checkAndUpdateState()) {
                $changed++;
            }
        }

        return $changed;
    }
}