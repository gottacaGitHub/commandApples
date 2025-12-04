<?php

use yii\log\FileTarget;

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
            'loginUrl' => ['site/login'],
        ],
        'session' => [
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
                'apples' => 'apple/index',
                'apples/create-random' => 'apple/create-random',
                'apples/fall/<id:\d+>' => 'apple/fall',
                'apples/eat/<id:\d+>' => 'apple/eat',
                'apples/delete/<id:\d+>' => 'apple/delete',
                'apples/check-rotten' => 'apple/check-rotten',
                'api/apples' => 'apple/api-index',
                'api/apples/create-random' => 'apple/api-create-random',
                'api/apples/fall/<id:\d+>' => 'apple/api-fall',
                'api/apples/eat/<id:\d+>' => 'apple/api-eat',
            ],
        ],
    ],
    'params' => $params,
    'container' => require __DIR__ . '/dependencies.php',

];
