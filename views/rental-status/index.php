<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Статусы аренды';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="rental-status-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить статус аренды', ['create'], ['class' => 'btn btn-success']) ?>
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
                'label' => 'Статус аренды',
            ],

            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Действия',
            ],
        ],
    ]); ?>

</div>