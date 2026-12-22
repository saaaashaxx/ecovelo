
<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Статусы велосипедов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="bike-status-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить статус', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'status',
                'label' => 'Статус велосипеда',
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Действия',
            ],
        ],
    ]); ?>

</div>
