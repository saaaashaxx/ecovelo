<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use app\assets\AppAsset;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => 'EcoVelo',
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar navbar-expand-md navbar-dark bg-green'],
]);

$items = [
    ['label' => 'Главная', 'url' => ['/site/index']],
    ['label' => 'О нас', 'url' => ['/site/about']],
    ['label' => 'Контакты', 'url' => ['/site/contact']],
];

if (!Yii::$app->user->isGuest) {
    $items[] = ['label' => 'Заявки', 'url' => ['/rental/index']];

    if (Yii::$app->user->identity->isAdmin()) {
        $items[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
    }

    $items[] = [
        'label' => 'Выход (' . Html::encode(Yii::$app->user->identity->email) . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
        ],
    ];
} else {
    $items[] = ['label' => 'Регистрация', 'url' => ['/user/create']];
    $items[] = ['label' => 'Вход', 'url' => ['/site/login']];
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ml-auto'],
    'items' => $items,
]);

NavBar::end();
?>

<div class="container">
    <?= \app\widgets\Alert::widget() ?>
    <?= $content ?>
</div>

<footer class="footer">
    <div class="container">
        <p>EcoVelo — аренда электровелосипедов</p>
        <p>© <?= date('Y') ?> Все права защищены</p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
