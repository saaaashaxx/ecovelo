
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model app\models\BikeStatusSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="bike-status-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id')->label('Номер') ?>

    <?= $form->field($model, 'status')->label('Статус велосипеда') ?>

    <div class="form-group">
        <?= Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Сбросить', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
