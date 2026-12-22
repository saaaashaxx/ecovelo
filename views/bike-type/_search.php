
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model app\models\BikeTypeSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="bike-type-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id')->label('Номер') ?>

    <?= $form->field($model, 'type')->label('Тип велосипеда') ?>

    <?= $form->field($model, 'description')->label('Описание') ?>

    <div class="form-group">
        <?= Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Сбросить', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
