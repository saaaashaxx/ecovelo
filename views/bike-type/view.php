
<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Тип велосипеда №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Типы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="bike-type-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>

        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы действительно хотите удалить этот тип велосипеда?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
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
        ],
    ]) ?>

</div>
