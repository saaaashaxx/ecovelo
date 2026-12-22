<?php

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Вход в аккаунт';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>Пожалуйста, заполните поля для входа в аккаунт:</p>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'layout' => 'horizontal',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'col-lg-2 col-form-label'],
            'inputOptions' => ['class' => 'col-lg-4 form-control'],
            'errorOptions' => ['class' => 'col-lg-6 invalid-feedback'],
        ],
    ]); ?>

    <?= $form->field($model, 'username')->textInput([
        'autofocus' => true,
        'placeholder' => 'Введите логин или email',
    ]) ?>

    <?= $form->field($model, 'password')->passwordInput([
        'placeholder' => 'Введите пароль',
    ]) ?>

    <div class="form-group row">
        <div class="offset-lg-2 col-lg-10">
            <?= Html::activeCheckbox($model, 'rememberMe', [
                'label' => 'Запомнить меня',
                'labelOptions' => [
                    'style' => 'display: inline; cursor: pointer; margin-left: 5px;',
                ],
                'uncheck' => '0',
                'value' => '1',
            ]) ?>
        </div>
    </div>

    <div class="form-group">
        <div class="offset-lg-2 col-lg-10">
            <?= Html::submitButton('Войти', [
                'class' => 'btn btn-success',
                'name' => 'login-button',
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

    <div style="color: #777; margin-top: 20px;">
        <p>Введите свои данные для входа в систему EcoVelo.</p>
    </div>

</div>
