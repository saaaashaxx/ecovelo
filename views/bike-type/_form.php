
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model app\models\BikeType */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="bike-type-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'type')->textInput(['maxlength' => true])->label('Тип велосипеда') ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6])->label('Описание') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
