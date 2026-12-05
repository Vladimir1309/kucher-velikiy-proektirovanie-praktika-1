<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'ЭкоБайк — Аренда электровелосипедов для эко-троп';


$routes = [
    [
        'title' => 'Река и набережная',
        'desc' => 'Спокойный маршрут вдоль воды с панорамными видами и оборудованными зонами отдыха.',
        'meta' => '12 км · 1 час',
        'img' => '@web/images/route-river.jpg',
        'alt' => 'Городской силуэт в золотом свете за спокойным озером',
    ],
    [
        'title' => 'Парк',
        'desc' => 'Широкие тенистые аллеи и извилистые дорожки среди вековых деревьев для неспешной прогулки.',
        'meta' => '9 км · 45 мин',
        'img' => '@web/images/route-park.jpg',
        'alt' => 'Широкий парковый пейзаж с зелёными деревьями и извилистой дорожкой',
    ],
    [
        'title' => 'Лесопарк',
        'desc' => 'Настоящая лесная эко-тропа с чистым хвойным воздухом и лёгкими перепадами высот.',
        'meta' => '18 км · 1.5 часа',
        'img' => '@web/images/route-forest.jpg',
        'alt' => 'Лесная эко-тропа среди высоких деревьев в тёплом утреннем свете',
    ],
];

$bikes = [
    [
        'title' => 'Городской Classic',
        'specs' => 'До 60 км · 25 км/ч',
        'price' => '600 ₽/час',
        'img' => '@web/images/bike-city-black.jpg',
        'alt' => 'Матовый чёрный городской электровелосипед с низкой рамой',
    ],
    [
        'title' => 'Горный Trail',
        'specs' => 'До 80 км · 28 км/ч',
        'price' => '850 ₽/час',
        'img' => '@web/images/bike-mountain.jpg',
        'alt' => 'Серебристо-серый горный электровелосипед с амортизационной вилкой',
    ],
    [
        'title' => 'Гибрид EcoTour',
        'specs' => 'До 70 км · 25 км/ч',
        'price' => '750 ₽/час',
        'img' => '@web/images/bike-hybrid.jpg',
        'alt' => 'Тёмно-зелёный гибридный электровелосипед',
    ],
    [
        'title' => 'Городской Comfort',
        'specs' => 'До 60 км · 25 км/ч',
        'price' => '600 ₽/час',
        'img' => '@web/images/bike-city-blue.jpg',
        'alt' => 'Тёмно-синий городской электровелосипед',
    ],
    [
        'title' => 'Трассовый Cruise',
        'specs' => 'До 70 км · 25 км/ч',
        'price' => '700 ₽/час',
        'img' => '@web/images/bike-road.jpg',
        'alt' => 'Белый трассовый электровелосипед',
    ],
];
?>

<div class="site-index">

    <!-- 1. Hero-секция -->
    <section class="eco-hero">
        <div class="container">
            <div class="eco-hero-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6 p-4 p-lg-5">
                        <span class="eco-badge mb-3">Экологичные велопрогулки</span>
                        <h1 class="eco-hero-title mb-3">Арендуйте электровелосипед и откройте эко-тропы</h1>
                        <p class="eco-hero-subtitle mb-4">
                            Комфортные велопрогулки по живописным лесным и парковым маршрутам без лишних усилий
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <?= Html::a('Выбрать электровелосипед', ['#catalog'], ['class' => 'btn btn-eco-accent btn-lg px-4']) ?>
                            <?= Html::a('Смотреть маршруты', ['#routes'], ['class' => 'btn btn-eco-outline-light btn-lg px-4']) ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="eco-hero-img-wrap">
                            <?= Html::img('@web/images/hero.jpg', [
                                'alt' => 'Два человека едут на современных электровелосипедах по солнечной лесной эко-тропе',
                                'class' => 'img-fluid eco-hero-img',
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Преимущества сервиса -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <div class="eco-feature-card h-100">
                        <div class="eco-feature-icon">🌿</div>
                        <h2 class="eco-feature-title">Экологичный транспорт</h2>
                        <p class="eco-feature-desc mb-0">Нулевой уровень выбросов и бережное отношение к природе заповедных зон.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="eco-feature-card h-100">
                        <div class="eco-feature-icon">🔋</div>
                        <h2 class="eco-feature-title">Запас хода до 80 км</h2>
                        <p class="eco-feature-desc mb-0">Ёмкие аккумуляторы позволяют проехать даже длинные лесные маршруты на одном заряде.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="eco-feature-card h-100">
                        <div class="eco-feature-icon">🗺️</div>
                        <h2 class="eco-feature-title">Готовые эко-маршруты</h2>
                        <p class="eco-feature-desc mb-0">Проверенные живописные тропы разной сложности с удобной навигацией.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="eco-feature-card h-100">
                        <div class="eco-feature-icon">⚡</div>
                        <h2 class="eco-feature-title">Быстрая онлайн-бронь</h2>
                        <p class="eco-feature-desc mb-0">Оформление аренды за пару минут — велосипед будет ждать вас к выбранному времени.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Популярные маршруты и эко-тропы -->
    <section id="routes" class="py-5 eco-section-alt">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="eco-section-kicker">Куда поехать</span>
                    <h2 class="eco-section-title mb-0">Популярные маршруты и эко-тропы</h2>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($routes as $route): ?>
                    <div class="col-md-4">
                        <div class="card eco-card h-100">
                            <div class="eco-card-img-box">
                                <?= Html::img($route['img'], [
                                    'alt' => $route['alt'],
                                    'class' => 'card-img-top eco-card-img',
                                ]) ?>
                                <span class="eco-card-badge"><?= Html::encode($route['meta']) ?></span>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <h3 class="eco-card-title"><?= Html::encode($route['title']) ?></h3>
                                <p class="eco-card-text flex-grow-1"><?= Html::encode($route['desc']) ?></p>
                                <?= Html::a('Подробнее →', ['/site/about'], ['class' => 'eco-link mt-2']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. Популярные модели электровелосипедов -->
    <section id="catalog" class="py-5">
        <div class="container">
            <div class="mb-4">
                <span class="eco-section-kicker">Наш парк</span>
                <h2 class="eco-section-title mb-0">Популярные модели электровелосипедов</h2>
            </div>

            <div class="row g-4">
                <?php foreach ($bikes as $bike): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card eco-card h-100">
                            <div class="eco-card-img-box eco-bike-img-box">
                                <?= Html::img($bike['img'], [
                                    'alt' => $bike['alt'],
                                    'class' => 'card-img-top eco-card-img',
                                ]) ?>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h3 class="eco-card-title mb-0"><?= Html::encode($bike['title']) ?></h3>
                                    <span class="eco-price-tag"><?= Html::encode($bike['price']) ?></span>
                                </div>
                                <p class="eco-bike-specs mb-3"><?= Html::encode($bike['specs']) ?></p>
                                <?= Html::a('Арендовать', ['/site/contact'], ['class' => 'btn btn-eco-primary w-100 mt-auto']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. Как арендовать -->
    <section id="how-to-rent" class="py-5 eco-section-alt">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="eco-rounded-photo">
                        <?= Html::img('@web/images/how-to-rent.jpg', [
                            'alt' => 'Два велосипедиста на лесной тропе у спокойной реки',
                            'class' => 'img-fluid rounded-4 shadow-sm',
                        ]) ?>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span class="eco-section-kicker">Простой процесс</span>
                    <h2 class="eco-section-title mb-4">Как арендовать</h2>

