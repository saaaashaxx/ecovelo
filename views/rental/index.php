
<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Аренда электровелосипедов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="rental-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить аренду', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn', 'header' => '№'],

            [
                'attribute' => 'id',
                'label' => 'Номер',
            ],
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => function ($model) {
                    return $model->user ? $model->user->email : 'Не указан';
                },
            ],
            [
                'attribute' => 'bike_id',
                'label' => 'Электровелосипед',
                'value' => function ($model) {
                    return $model->bike ? $model->bike->name : 'Не указан';
                },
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
                'label' => 'Статус аренды',
                'value' => function ($model) {
                    return $model->status ? $model->status->status : 'Не указан';
                },
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Действия',
            ],
        ],
    ]); ?>

</div>
