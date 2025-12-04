<?php

namespace backend\controllers;

use Exception;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use backend\services\AppleService;
use backend\mappers\AppleMapper;

class AppleController extends Controller
{
    private AppleService $appleService;

    public function __construct($id, $module, AppleService $appleService, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->appleService = $appleService;
    }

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
                        'allow' => true,
                        'roles' => ['@'],                     ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create-random' => ['post'],
                    'fall' => ['post'],
                    'eat' => ['post'],
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Список яблок
     * @return string
     */
    public function actionIndex(): string
    {
        $apples = $this->appleService->getAllApples();

        return $this->render('index', [
            'apples' => $apples,
        ]);
    }

    /**
     * Создание случайных яблок
     * @return Response
     */
    public function actionCreateRandom(): Response
    {
        $count = Yii::$app->request->post('count', 5);

        try {
            $this->appleService->createRandomApples((int)$count);
            Yii::$app->session->setFlash('success', "Создано $count случайных яблок");
        } catch (Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * Уронить яблоко
     * @param int $id
     * @return Response
     */
    public function actionFall(int $id): Response
    {
        try {
            $this->appleService->fallApple($id);
            Yii::$app->session->setFlash('success', 'Яблоко упало на землю');
        } catch (Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * Откусить яблоко
     * @param int $id
     * @return Response
     */
    public function actionEat(int $id): Response
    {
        $percent = Yii::$app->request->post('percent');

        try {
            $this->appleService->eatApple($id, (float)$percent);
            Yii::$app->session->setFlash('success', "Откушено $percent% яблока");
        } catch (Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * Удалить яблоко
     * @param int $id
     * @return Response
     */
    public function actionDelete(int $id): Response
    {
        try {
            $this->appleService->deleteApple($id);
            Yii::$app->session->setFlash('success', 'Яблоко удалено');
        } catch (Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * Проверить гниение всех яблок
     * @return Response
     */
    public function actionCheckRotten(): Response
    {
        try {
            $changed = $this->appleService->checkAllForRotten();
            Yii::$app->session->setFlash('success', "Проверка гниения завершена. Изменилось $changed яблок");
        } catch (Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    /**
     * API: Получить все яблоки в JSON формате
     * @return array
     */
    public function actionApiIndex(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $apples = $this->appleService->getAllApples();

        $applesArray = array_map(function ($apple) {
            return AppleMapper::toApiArray($apple);
        }, $apples);

        return [
            'success' => true,
            'data' => $applesArray,
        ];
    }

    /**
     * API: Создать случайные яблоки
     * @return array
     */
    public function actionApiCreateRandom(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $count = Yii::$app->request->post('count', 5);

        try {
            $apples = $this->appleService->createRandomApples((int)$count);
            $applesArray = array_map(function ($apple) {
                return AppleMapper::toApiArray($apple);
            }, $apples);

            return [
                'success' => true,
                'message' => "Создано $count случайных яблок",
                'apples' => $applesArray,
            ];
        } catch (Exception $e) {
            Yii::$app->response->statusCode = 400;
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * API: Уронить яблоко
     * @param int $id
     * @return array
     */
    public function actionApiFall(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $apple = $this->appleService->fallApple($id);
            return [
                'success' => true,
                'message' => 'Яблоко упало на землю',
                'apple' => AppleMapper::toApiArray($apple),
            ];
        } catch (Exception $e) {
            Yii::$app->response->statusCode = 400;
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * API: Откусить яблоко
     * @param int $id
     * @return array
     */
    public function actionApiEat(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $percent = Yii::$app->request->post('percent');

        try {
            $apple = $this->appleService->eatApple($id, (float)$percent);
            return [
                'success' => true,
                'message' => "Откушено $percent% яблока",
                'apple' => AppleMapper::toApiArray($apple),
            ];
        } catch (Exception $e) {
            Yii::$app->response->statusCode = 400;
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}