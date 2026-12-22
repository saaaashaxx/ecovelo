<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Контакты';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="contact-page">

    <h1>Свяжитесь с нами</h1>

    <p>
        Хотите арендовать электровелосипед или задать вопрос?
        Напишите нам через форму ниже.
    </p>

    <div class="row">
        <div class="col-md-5">
            <div class="contact-info">
                <h3>Наши контакты</h3>

                <p>Телефон: +7 (900) 123-45-67</p>
                <p>Email: hello@ecovelo.ru</p>
                <p>Сервис аренды EcoVelo</p>
            </div>
        </div>

        <div class="col-md-7">

            <?php $form = ActiveForm::begin([
                'id' => 'contact-form',
            ]); ?>

            <?= $form->field($model, 'name')->textInput([
                'placeholder' => 'Введите ваше имя'
            ])->label('Имя') ?>

            <?= $form->field($model, 'email')->textInput([
                'placeholder' => 'Введите email'
            ])->label('Электронная почта') ?>

            <?= $form->field($model, 'subject')->textInput([
                'placeholder' => 'Тема сообщения'
            ])->label('Тема') ?>

            <?= $form->field($model, 'body')->textarea([
                'rows' => 5,
                'placeholder' => 'Напишите сообщение...'
            ])->label('Сообщение') ?>

            <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                'template' => '{image} {input}',
            ])->label('Проверочный код') ?>

            <div>
                <?= Html::submitButton('Отправить сообщение', [
                    'class' => 'btn btn-success',
                    'name' => 'contact-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>
