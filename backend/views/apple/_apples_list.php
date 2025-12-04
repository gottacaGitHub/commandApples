<?php

use yii\helpers\Html;
use backend\dto\AppleDto;

/** @var AppleDto[] $apples */
?>

<div class="row">
    <?php foreach ($apples as $apple): ?>
        <?php
        $sizePercent = round($apple->size * 100, 1);
        $eatenPercent = round($apple->eatenPercent, 1);
        $rottenProgress = 0;

        if ($apple->fellAt && !$apple->isRotten && $apple->timeUntilRotten !== null) {
            $passedTime = time() - $apple->fellAt;
            $totalRottenTime = 5 * 3600; // 5 часов
            $rottenProgress = min(100, round(($passedTime / $totalRottenTime) * 100, 2));
        }
        ?>
        <div class="col-md-4 mb-4">
            <div class="card apple-card border-<?= $apple->statusClass ?>">
                <div class="card-header bg-<?= $apple->statusClass ?> text-white">
                    <h5 class="mb-0">
                        Яблоко #<?= $apple->id ?>
                        <span class="badge badge-light float-right"><?= $apple->statusName ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <strong>Цвет:</strong><br>
                            <span class="color-badge" style="background-color: <?= $apple->color ?>">
                                <?= $apple->colorLabel ?>
                            </span>
                        </div>
                        <div class="col-6">
                            <strong>Размер:</strong><br>
                            <div class="h4"><?= $sizePercent ?>%</div>
                        </div>
                    </div>

                    <div class="progress-container">
                        <strong>Съедено:</strong>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-info" role="progressbar"
                                 style="width: <?= $eatenPercent ?>%"
                                 aria-valuenow="<?= $eatenPercent ?>"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                                <?= $eatenPercent ?>%
                            </div>
                        </div>
                    </div>

                    <?php if ($apple->fellAt): ?>
                        <div class="row mt-2">
                            <div class="col-12">
                                <strong>На земле:</strong> <?= $apple->timeOnGroundFormatted ?><br>
                                <?php if ($apple->timeUntilRotten !== null && !$apple->isRotten): ?>
                                    <small class="text-muted">
                                        До гниения: <?= floor($apple->timeUntilRotten / 3600) ?> ч.
                                        <?= floor(($apple->timeUntilRotten % 3600) / 60) ?> м.
                                        <div class="progress" style="height: 5px; margin-top: 5px;">
                                            <div class="progress-bar bg-warning" role="progressbar"
                                                 style="width: <?= $rottenProgress ?>%">
                                            </div>
                                        </div>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <div class="btn-group btn-group-sm w-100" role="group">
                        <?php if ($apple->canFall): ?>
                            <?= Html::a('Уронить', ['fall', 'id' => $apple->id], [
                                    'class' => 'btn btn-warning',
                                    'data' => [
                                            'confirm' => 'Уронить яблоко?',
                                            'method' => 'post',
                                    ]
                            ]) ?>
                        <?php endif; ?>

                        <?php if ($apple->canEat): ?>
                            <button type="button" class="btn btn-primary"
                                    onclick="showEatModal(<?= $apple->id ?>, <?= $sizePercent ?>)">
                                Съесть
                            </button>
                        <?php endif; ?>

                        <?= Html::a('Удалить', ['delete', 'id' => $apple->id], [
                                'class' => 'btn btn-danger',
                                'data' => [
                                        'confirm' => 'Удалить яблоко?',
                                        'method' => 'post',
                                ]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>