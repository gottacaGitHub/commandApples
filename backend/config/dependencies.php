<?php

use backend\mappers\AppleMapper;
use backend\repositories\AppleRepository;
use backend\services\AppleService;

return [
    'singletons' => [
        AppleRepository::class => AppleRepository::class,
        AppleMapper::class => AppleMapper::class,
        AppleService::class => function () {
            return new AppleService(
                Yii::$container->get(AppleRepository::class),
                Yii::$container->get(AppleMapper::class)
            );
        },
    ],
];