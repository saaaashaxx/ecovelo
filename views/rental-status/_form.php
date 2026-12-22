<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="rental-status-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status')
        ->textInput(['maxlength' => true])
        ->label('Статус аренды') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>