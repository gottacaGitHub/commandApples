<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход в панель управления яблоками';
?>
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title text-center"><?= Html::encode($this->title) ?></h1>
            </div>
            <div class="card-body">
                <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'options' => ['class' => 'form-horizontal'],
                ]); ?>

                <?= $form->field($model, 'username')->textInput([
                        'autofocus' => true,
                        'class' => 'form-control',
                        'placeholder' => 'Введите имя пользователя'
                ])->label('Имя пользователя') ?>

                <?= $form->field($model, 'password')->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => 'Введите пароль'
                ])->label('Пароль') ?>

                <?= $form->field($model, 'rememberMe')->checkbox([
                        'template' => "<div class=\"form-check\">{input} {label}</div>\n<div class=\"form-text\">{error}</div>",
                ])->label('Запомнить меня') ?>

                <div class="form-group">
                    <div class="col-sm-12">
                        <?= Html::submitButton('Войти', [
                                'class' => 'btn btn-primary btn-block',
                                'name' => 'login-button'
                        ]) ?>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                    <div class="alert alert-danger mt-3">
                        <?= Yii::$app->session->getFlash('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('success')): ?>
                    <div class="alert alert-success mt-3">
                        <?= Yii::$app->session->getFlash('success') ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer text-center">
                <small class="text-muted">
                    Тестовые учетные данные:<br>
                    <strong>Логин:</strong> bayer.hudson<br>
                    <strong>Пароль:</strong> password_0
                </small>
            </div>
        </div>
    </div>
</div>