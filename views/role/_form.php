<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="role-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'role')
        ->textInput(['maxlength' => true])
        ->label('Название роли') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>