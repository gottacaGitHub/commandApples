<?php

use yii\helpers\Html;
use yii\helpers\Url;
use backend\dto\AppleDto;
use yii\web\View;

/** @var AppleDto[] $apples */

$this->title = 'Управление яблоками';
$this->params['breadcrumbs'][] = $this->title;

$this->registerMetaTag(['name' => 'csrf-token', 'content' => Yii::$app->request->csrfToken], 'csrf-token');
$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', ['position' => View::POS_HEAD]);
$this->registerCss(<<<CSS
.apple-card {
    transition: all 0.3s ease;
}
.apple-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.color-badge {
    padding: 5px 10px;
    border-radius: 12px;
    color: white;
    font-weight: bold;
}
.progress-container {
    margin: 10px 0;
}
.eat-form {
    display: inline;
}
CSS
);
?>
<div class="apple-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Действия</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <?= Html::beginForm(['create-random'], 'post', ['style' => 'display:inline;']) ?>
                        <?= Html::hiddenInput('count', 5) ?>
                        <?= Html::submitButton('Создать 5 случайных яблок', ['class' => 'btn btn-success']) ?>
                        <?= Html::endForm() ?>
                        <button class="btn btn-primary" onclick="loadData()">Обновить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="apples-container">
        <?= $this->render('_apples_list', ['apples' => $apples]) ?>
    </div>
</div>

<div class="modal fade" id="eatModal" tabindex="-1" role="dialog" aria-labelledby="eatModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eatModalLabel">Откусить яблоко</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="eat-form">
                    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                    <input type="hidden" id="apple-id" name="id">
                    <div class="form-group">
                        <label for="percent">Сколько процентов откусить?</label>
                        <input type="number" class="form-control" id="percent" name="percent"
                               min="1" max="100" step="1" value="25" required>
                        <small class="form-text text-muted">Можно откусить от 1% до 100%</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-primary" onclick="submitEatForm()">Откусить</button>
            </div>
        </div>
    </div>
</div>

<script>
    const csrfToken = '<?= Yii::$app->request->csrfToken ?>';
    const csrfParam = '<?= Yii::$app->request->csrfParam ?>';
    let currentAppleId = null;
    let eatModal = null;

    document.addEventListener('DOMContentLoaded', function() {
        eatModal = new bootstrap.Modal(document.getElementById('eatModal'));
    });

    function loadData() {
        $.ajax({
            url: '<?= Url::to(['apple/api-index']) ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updatePage(response.data);
                    showNotification('Данные обновлены', 'success');
                }
            },
            error: function(xhr, status, error) {
                console.log('Ошибка загрузки:', error);
                showNotification('Ошибка при загрузке данных', 'error');
            }
        });
    }

    function updatePage(apples) {
        let applesHtml = '';

        apples.forEach(apple => {
            const sizePercent = (apple.size * 100).toFixed(1);
            const eatenPercent = apple.eatenPercent.toFixed(1);
            const rottenProgress = apple.rottenProgress || 0;

            applesHtml += `
            <div class="col-md-4 mb-4">
                <div class="card apple-card border-${apple.statusClass}">
                    <div class="card-header bg-${apple.statusClass} text-white">
                        <h5 class="mb-0">
                            Яблоко #${apple.id}
                            <span class="badge badge-light float-right">${apple.statusName}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <strong>Цвет:</strong><br>
                                <span class="color-badge" style="background-color: ${apple.color}">
                                    ${apple.colorLabel}
                                </span>
                            </div>
                            <div class="col-6">
                                <strong>Размер:</strong><br>
                                <div class="h4">${sizePercent}%</div>
                            </div>
                        </div>

                        <div class="progress-container">
                            <strong>Съедено:</strong>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" role="progressbar"
                                     style="width: ${eatenPercent}%"
                                     aria-valuenow="${eatenPercent}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">
                                    ${eatenPercent}%
                                </div>
                            </div>
                        </div>

                        ${apple.fellAt ? `
                            <div class="row mt-2">
                                <div class="col-12">
                                    <strong>На земле:</strong> ${apple.timeOnGroundFormatted || ''}<br>
                                    ${!apple.isRotten && apple.timeUntilRotten ? `
                                        <small class="text-muted">
                                            До гниения: ${Math.floor(apple.timeUntilRotten / 3600)} ч.
                                            ${Math.floor((apple.timeUntilRotten % 3600) / 60)} м.
                                            <div class="progress" style="height: 5px; margin-top: 5px;">
                                                <div class="progress-bar bg-warning" role="progressbar"
                                                     style="width: ${rottenProgress}%">
                                                </div>
                                            </div>
                                        </small>
                                    ` : ''}
                                </div>
                            </div>
                        ` : ''}
                    </div>
                    <div class="card-footer">
                        <div class="btn-group btn-group-sm w-100" role="group">
                            ${apple.canFall ? `
                                <button class="btn btn-warning" onclick="fallApple(${apple.id})">Уронить</button>
                            ` : ''}

                            ${apple.canEat ? `
                                <button class="btn btn-primary" onclick="showEatModal(${apple.id}, ${sizePercent})">Съесть</button>
                            ` : ''}

                            <button class="btn btn-danger" onclick="deleteApple(${apple.id})">Удалить</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        });

        $('#apples-container').html('<div class="row">' + applesHtml + '</div>');
    }

    function showEatModal(appleId, remainingPercent) {
        currentAppleId = appleId;
        const maxPercent = Math.min(100, parseFloat(remainingPercent));
        const percentInput = document.getElementById('percent');
        percentInput.setAttribute('max', maxPercent);
        percentInput.value = Math.min(25, maxPercent);

        if (eatModal) {
            eatModal.show();
        } else {
            eatModal = new bootstrap.Modal(document.getElementById('eatModal'));
            eatModal.show();
        }
    }

    function submitEatForm() {
        const percent = document.getElementById('percent').value;
        const appleId = currentAppleId;

        if (!percent || percent <= 0 || percent > 100) {
            showNotification('Введите корректный процент', 'error');
            return;
        }

        console.log('Отправка запроса на съедание:', appleId, percent);

        $.ajax({
            url: '<?= Url::to(['apple/api-eat', 'id' => '']) ?>' + appleId,
            type: 'POST',
            data: {
                [csrfParam]: csrfToken,
                percent: percent
            },
            dataType: 'json',
            success: function(response) {
                console.log('Ответ сервера:', response);
                if (response.success) {
                    showNotification(response.message, 'success');
                    loadData();
                    if (eatModal) {
                        eatModal.hide();
                    }
                } else {
                    showNotification(response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.log('Ошибка AJAX:', xhr.responseText);
                showNotification('Ошибка при выполнении запроса', 'error');
            }
        });
    }

    function fallApple(appleId) {
        if (!confirm('Уронить яблоко?')) return;

        $.ajax({
            url: '<?= Url::to(['apple/api-fall', 'id' => '']) ?>' + appleId,
            type: 'POST',
            data: {
                [csrfParam]: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    loadData();
                } else {
                    showNotification(response.message, 'error');
                }
            },
            error: function(xhr) {
                console.log('Ошибка:', xhr.responseText);
                showNotification('Ошибка при выполнении запроса', 'error');
            }
        });
    }

    function deleteApple(appleId) {
        if (!confirm('Удалить яблоко?')) return;

        $.ajax({
            url: '<?= Url::to(['apple/delete', 'id' => '']) ?>' + appleId,
            type: 'POST',
            data: {
                [csrfParam]: csrfToken
            },
            success: function() {
                showNotification('Яблоко удалено', 'success');
                loadData();
            },
            error: function(xhr) {
                console.log('Ошибка:', xhr.responseText);
                showNotification('Ошибка при удалении', 'error');
            }
        });
    }


    function showNotification(message, type = 'info') {
        const alertClass = type === 'success' ? 'alert-success' :
            type === 'error' ? 'alert-danger' : 'alert-info';

        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;

        $('body').append(alertHtml);

        setTimeout(() => {
            $('.alert').alert('close');
        }, 5000);
    }
</script>