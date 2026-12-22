
<?php

use yii\helpers\Html;

$this->title = 'Добавить статус велосипеда';
$this->params['breadcrumbs'][] = ['label' => 'Статусы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="bike-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
