
<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Типы велосипедов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="bike-type-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить тип велосипеда', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'type',
                'label' => 'Тип велосипеда',
            ],
            [
                'attribute' => 'description',
                'label' => 'Описание',
                'format' => 'ntext',
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Действия',
            ],
        ],
    ]); ?>

</div>

