<?php

use yii\helpers\Html;

$this->title = 'Изменить статус аренды №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Статусы аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Изменить';
?>

<div class="rental-status-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>