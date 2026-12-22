
<?php

use yii\helpers\Html;

$this->title = 'Добавить тип велосипеда';
$this->params['breadcrumbs'][] = ['label' => 'Типы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="bike-type-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
