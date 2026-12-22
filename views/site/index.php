<?php
$this->title = 'EcoVelo - Аренда электровелосипедов';
?>

<div class="main-banner">
    <h1>Добро пожаловать в EcoVelo!</h1>
    <p>Арендуй электровелосипед и отправляйся на прогулку по красивым местам.</p>
    <a href="<?= \yii\helpers\Url::to(['/rental/create']) ?>" class="btn btn-success btn-lg pulse-button">
        Арендовать электровелосипед
    </a>
</div>

<h2 class="text-center section-heading">Популярные маршруты</h2>

<div class="row">
    <div class="col-md-4">
        <div class="popular-route">
            <img src="<?= Yii::$app->request->baseUrl ?>/images/forestb.jpg" alt="Лесной маршрут">
            <h3>Лесная тропа</h3>
            <p>Прогулка среди деревьев и свежего воздуха. 15 км.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="popular-route">
            <img src="<?= Yii::$app->request->baseUrl ?>/images/mountb.jpg" alt="Горный маршрут">
            <h3>Горный маршрут</h3>
            <p>Путешествие по живописным горным тропам. 20 км.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="popular-route">
            <img src="<?= Yii::$app->request->baseUrl ?>/images/cityb.jpg" alt="Городской маршрут">
            <h3>Городской маршрут</h3>
            <p>Открой интересные места города. 8 км.</p>
        </div>
    </div>
</div>

<h2 class="text-center section-heading" id="bikes">Наши велосипеды</h2>

<div class="row">
    <div class="col-md-4">
        <div class="bike-card">
            <img src="<?= Yii::$app->request->baseUrl ?>/images/city.jpg" alt="Велосипед">
            <h3>City Bike</h3>
            <p>Удобный велосипед для прогулок по городу.</p>
            <strong>900 рублей / день</strong>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bike-card">
            <img src="<?= Yii::$app->request->baseUrl ?>/images/mount.jpg" alt="Горный велосипед">
            <h3>Mountain Bike</h3>
            <p>Подходит для поездок по лесным тропам.</p>
            <strong>1200 рублей / день</strong>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bike-card">
            <img src="<?= Yii::$app->request->baseUrl ?>/images/tour.jpg" alt="Туристический велосипед">
            <h3>Tour Bike</h3>
            <p>Отличный вариант для дальних прогулок.</p>
            <strong>1500 рублей / день</strong>
        </div>
    </div>
</div>

<div class="route-block">
    <h2>Открой для себя эко-тропы!</h2>
    <p>Выбирай интересные маршруты, наслаждайся природой и проводи время с пользой.</p>
    <a href="<?= \yii\helpers\Url::to(['/site/contact']) ?>" class="btn btn-success">
        Связаться с нами
    </a>
</div>
