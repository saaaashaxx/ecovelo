
<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Электровелосипеды';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="bike-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить велосипед', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'name',
                'label' => 'Название велосипеда',
            ],
            [
                'attribute' => 'type_id',
                'label' => 'Тип велосипеда',
                'value' => function ($model) {
                    return $model->type ? $model->type->type : 'Не указан';
                },
            ],
            [
                'attribute' => 'status_id',
                'label' => 'Статус',
                'value' => function ($model) {
                    return $model->status ? $model->status->status : 'Не указан';
                },
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Действия',
                'template' => '{view} {update} {delete}',
            ],
        ],
    ]); ?>

</div>
