
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model app\models\BikeStatus */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="bike-status-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true])->label('Статус велосипеда') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
