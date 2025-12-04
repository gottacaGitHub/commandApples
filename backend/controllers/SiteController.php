<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\Response;
use common\models\LoginForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * @return string|Response
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['apple/index']);
        }

        $model = new LoginForm();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            if ($model->load($post)) {
                if ($model->login()) {
                    return $this->redirect(['apple/index']);
                } else {
                    Yii::$app->session->setFlash('error', 'Неверное имя пользователя или пароль');
                }
            }
        }

        $this->layout = 'blank';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->redirect(['site/login']);
    }

    /**
     * @return Response
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['apple/index']);
    }
}