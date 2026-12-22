<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Rentals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rental-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger',
        'data' => [
            'confirm' => 'Вы действительно хотите удалить эту аренду?',
            'method' => 'post',
            'params' => [
                Yii::$app->request->csrfParam => Yii::$app->request->getCsrfToken(),
            ],
        ],
    ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
    'id',
    [
        'attribute' => 'user_id',
        'value' => $model->user ? $model->user->email : 'Не указан',
        'label' => 'Пользователь',
    ],

    [
        'attribute' => 'bike_id',
        'value' => $model->bike ? $model->bike->name : 'Не указан',
        'label' => 'Электровелосипед',
    ],

    [
        'attribute' => 'start_time',
        'label' => 'Начало аренды',
    ],

    [
        'attribute' => 'end_time',
        'label' => 'Окончание аренды',
    ],

    [
        'attribute' => 'status_id',
        'value' => $model->status ? $model->status->status : 'Не указан',
        'label' => 'Статус аренды',
    ],
],
    ]) ?>

</div>
