<?php

namespace backend\models;

use common\components\OptimisticLockBehavior;
use DomainException;
use InvalidArgumentException;
use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use backend\interfaces\AppleStateInterface;
use backend\states\AppleStateFactory;
use backend\enums\AppleStatus;
use backend\enums\AppleColor;
use yii\db\Exception;

/**
 * @property int $id
 * @property string $color
 * @property int $created_at
 * @property int|null $fell_at
 * @property int $status
 * @property float $eaten_percent
 * @property float $size
 * @property bool $is_deleted
 * @property int $updated_at
 * @property int $version
 */
class Apple extends ActiveRecord
{
    // 5 часов
    const ROTTEN_TIME = 5 * 3600;

    /**
     * @var AppleStateInterface|null
     */
    private ?AppleStateInterface $_state = null;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%apples}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
            [
                'class' => OptimisticLockBehavior::class,
                'attribute' => 'version',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['color'], 'required'],
            [['created_at', 'fell_at', 'status', 'updated_at', 'version'], 'integer'],
            [['eaten_percent', 'size'], 'number'],
            [['is_deleted'], 'boolean'],
            [['color'], 'string', 'max' => 32],
            ['color', 'in', 'range' => array_column(AppleColor::cases(), 'value')],
            ['status', 'in', 'range' => array_column(AppleStatus::cases(), 'value')],
            ['size', 'number', 'min' => 0, 'max' => 1],
            ['eaten_percent', 'number', 'min' => 0, 'max' => 100],
        ];
    }

    /**
     * Получить Enum статуса
     * @return AppleStatus
     */
    public function getStatusEnum(): AppleStatus
    {
        return AppleStatus::fromInt($this->status);
    }

    /**
     * Установить Enum статуса
     * @param AppleStatus $status
     */
    public function setStatusEnum(AppleStatus $status): void
    {
        $this->status = $status->value;
    }

    /**
     * Получить Enum цвета
     * @return AppleColor
     */
    public function getColorEnum(): AppleColor
    {
        return AppleColor::from($this->color);
    }

    /**
     * Установить Enum цвета
     * @param AppleColor $color
     */
    public function setColorEnum(AppleColor $color): void
    {
        $this->color = $color->value;
    }

    /**
     * Получить текущее состояние
     * @return AppleStateInterface
     */
    public function getState(): AppleStateInterface
    {
        if ($this->_state === null) {
            $this->_state = AppleStateFactory::create($this);
        }
        return $this->_state;
    }

    /**
     * Упасть на землю
     * @throws DomainException|Exception
     */
    public function fallToGround(): void
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $freshApple = self::findOne($this->id);
            $freshApple->getState()->fall();
            $freshApple->save(false);
            $transaction->commit();
            $this->refresh();
        } catch (Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Откусить яблоко
     * @param float $percent
     * @throws DomainException|InvalidArgumentException|Exception
     */
    public function eat(float $percent): void
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $freshApple = self::findOne($this->id);
            $freshApple->getState()->eat($percent);
            $freshApple->save(false);
            $transaction->commit();
            $this->refresh();
        } catch (Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Проверить и обновить состояние (для проверки гниения)
     * @return bool Изменилось ли состояние
     * @throws Exception
     */
    public function checkAndUpdateState(): bool
    {
        $oldStatus = $this->status;
        $this->getState()->checkRotten();

        if ($this->status !== $oldStatus) {
            $this->save(false);
            return true;
        }

        return false;
    }

    /**
     * Создание случайного яблока
     * @return Apple
     */
    public static function createRandom(): self
    {
        $apple = new self();
        $apple->setColorEnum(AppleColor::random());
        $apple->created_at = time() - rand(0, 30 * 24 * 3600);
        $apple->setStatusEnum(AppleStatus::ON_TREE);
        $apple->size = 1.00;
        $apple->eaten_percent = 0;
        $apple->is_deleted = false;
        $apple->version = 0;

        return $apple;
    }

    /**
     * Геттер для названия статуса
     * @return string
     */
    public function getStatusName(): string
    {
        return $this->getState()->getStatusName();
    }

    /**
     * Геттер для возможности съесть
     * @return bool
     */
    public function getCanEat(): bool
    {
        return $this->getState()->canEat();
    }

    /**
     * Геттер для возможности упасть
     * @return bool
     */
    public function getCanFall(): bool
    {
        return $this->getState()->canFall();
    }

    /**
     * Геттер для проверки гниения
     * @return bool
     */
    public function getIsRotten(): bool
    {
        return $this->getState()->isRotten();
    }

    /**
     * Форматированное время на земле
     * @return string|null
     */
    public function getTimeOnGroundFormatted(): ?string
    {
        if (!$this->fell_at) {
            return null;
        }

        $seconds = time() - $this->fell_at;
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        return sprintf('%d ч. %d м.', $hours, $minutes);
    }

    /**
     * Оставшееся время до гниения
     * @return int|null
     */
    public function getTimeUntilRotten(): ?int
    {
        if (!$this->fell_at || $this->status === AppleStatus::ROTTEN->value) {
            return null;
        }

        $timePassed = time() - $this->fell_at;
        return max(0, self::ROTTEN_TIME - $timePassed);
    }

    /**
     * Цвет для отображения (CSS класс)
     * @return string
     */
    public function getDisplayColor(): string
    {
        return $this->getColorEnum()->getLabel();
    }

    /**
     * CSS класс для состояния
     * @return string
     */
    public function getStatusClass(): string
    {
        return match($this->getStatusEnum()) {
            AppleStatus::ON_TREE => 'success',
            AppleStatus::ON_GROUND => 'warning',
            AppleStatus::ROTTEN => 'danger',
        };
    }
}