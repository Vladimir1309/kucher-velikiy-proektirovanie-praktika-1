<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'ЭкоБайк - Аренда электровелосипедов для эко-троп';


$routes = [
    [
        'title' => 'Река и набережная',
        'img' => '@web/images/route-river.jpg',
        'alt' => 'Городской силуэт в золотом свете за спокойным озером',
    ],
    [
        'title' => 'Парк',
        'img' => '@web/images/route-park.jpg',
        'alt' => 'Широкий парковый пейзаж с зелёными деревьями и извилистой дорожкой',
    ],
    [
        'title' => 'Лесопарк',
        'img' => '@web/images/route-forest.jpg',
        'alt' => 'Лесная эко-тропа среди высоких деревьев в тёплом утреннем свете',
    ],
];

$bikes = [
    [
        'title' => 'Городской',
        'specs' => 'До 60 км · 25 км/ч',
        'img' => '@web/images/bike-city-black.jpg',
        'alt' => 'Матовый чёрный городской электровелосипед с низкой рамой',
    ],
    [
        'title' => 'Горный',
        'specs' => 'До 80 км · 28 км/ч',
        'img' => '@web/images/bike-mountain.jpg',
        'alt' => 'Серебристо-серый горный электровелосипед с амортизационной вилкой',
    ],
    [
        'title' => 'Гибрид',
        'specs' => 'До 70 км · 25 км/ч',
        'img' => '@web/images/bike-hybrid.jpg',
        'alt' => 'Тёмно-зелёный гибридный электровелосипед',
    ],
    [
        'title' => 'Городской',
        'specs' => 'До 60 км · 25 км/ч',
        'img' => '@web/images/bike-city-blue.jpg',
        'alt' => 'Тёмно-синий городской электровелосипед',
    ],
    [
        'title' => 'Трассовый',
        'specs' => 'До 70 км · 25 км/ч',
        'img' => '@web/images/bike-road.jpg',
        'alt' => 'Белый трассовый электровелосипед',
    ],
];
?>

<?php
$this->registerLinkTag(['rel' => 'preconnect', 'href' => 'https://fonts.googleapis.com']);
$this->registerLinkTag(['rel' => 'preconnect', 'href' => 'https://fonts.gstatic.com', 'crossorigin' => '']);
$this->registerLinkTag([
    'rel' => 'stylesheet',
    'href' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
]);
?>

<div class="eco-home">
    <section class="hero-section">
        <div class="container-wide">
            <div class="hero-panel">
                <div class="hero-media">
                    <?= Html::img('@web/images/hero.jpg', [
                        'alt' => 'Два человека едут на современных электровелосипедах по солнечной лесной эко-тропе',
                        'class' => 'hero-img',
                        'width' => 1208,
                        'height' => 528,
                    ]) ?>
                </div>
                <div class="hero-scrim" aria-hidden="true"></div>
                <div class="hero-copy">
                    <h1 class="hero-title">
                        <span class="hero-line-wrap"><span class="hero-line">Арендуйте</span></span>
                        <span class="hero-line-wrap"><span class="hero-line">электровелосипед</span></span>
                        <span class="hero-line-wrap"><span class="hero-line">и откройте</span></span>
                        <span class="hero-line-wrap"><span class="hero-line">эко-тропы</span></span>
                    </h1>
                    <p class="hero-subline">Комфортные велопрогулки по живописным лесным и парковым маршрутам без лишних усилий</p>
                    <div class="hero-cta-wrap">
                        <?= Html::a('Выбрать электровелосипед', ['/site/index', '#' => 'fleet'], ['class' => 'btn-mint hero-cta pulse-button']) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="advantages-section" aria-label="Преимущества сервиса">
        <div class="container-narrow">
            <div class="advantages-grid">
                <article class="adv-card reveal-adv">
                    <svg class="adv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 19c2-6 7-11 14-14-1 7-6 13-14 14z"/>
                        <path d="M5 19l7-7"/>
                    </svg>
                    <h2 class="adv-title">Экологичный<br>транспорт</h2>
                </article>
                <article class="adv-card reveal-adv">
                    <svg class="adv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="17" height="10" rx="2"/>
                        <line x1="22" y1="10" x2="22" y2="14"/>
                        <rect x="5" y="10" width="8" height="4" rx=".5" fill="currentColor" stroke="none"/>
                    </svg>
                    <h2 class="adv-title">Запас хода<br>до 80 км</h2>
                </article>
                <article class="adv-card reveal-adv">
                    <svg class="adv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="6" cy="18" r="2.2"/>
                        <circle cx="18" cy="6" r="2.2"/>
                        <path d="M8.2 18H13a3 3 0 0 0 0-6h-2a3 3 0 0 1 0-6h4.8"/>
                    </svg>
                    <h2 class="adv-title">Готовые<br>эко-маршруты</h2>
                </article>
                <article class="adv-card reveal-adv">
                    <svg class="adv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <line x1="8" y1="3" x2="8" y2="7"/>
                        <line x1="16" y1="3" x2="16" y2="7"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                        <polyline points="9 15 11.2 17.2 15.5 13"/>
                    </svg>
                    <h2 class="adv-title">Быстрая<br>онлайн-бронь</h2>
                </article>
            </div>
        </div>
    </section>

    <section class="trails-section" id="trails">
        <div class="container-narrow">
            <h2 class="section-heading" id="routes">Популярные маршруты<br>и эко-тропы</h2>
            <div class="trails-grid">
                <?php foreach ($routes as $route): ?>
                    <article class="trail-card">
                        <div class="trail-photo-wrap">
                            <?= Html::img($route['img'], [
                                'alt' => $route['alt'],
                                'class' => 'trail-photo',
                                'width' => 372,
                                'height' => 264,
                            ]) ?>
                        </div>
                        <div class="trail-body">
                            <h3 class="trail-title"><?= Html::encode($route['title']) ?></h3>
                            <?= Html::a(
                                '<span>Подробнее</span><svg class="trail-link-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>',
                                ['/site/index', '#' => 'trails'],
                                ['class' => 'trail-link']
                            ) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="fleet-section" id="fleet">
        <div class="container-wide">
            <h2 class="fleet-heading">Популярные модели<br>электровелосипедов</h2>
            <div class="fleet-track">
                <div class="fleet-row">
                    <?php foreach ($bikes as $bike): ?>
                        <article class="bike-card reveal-fleet">
                            <div class="bike-top">
                                <div class="bike-info">
                                    <h3 class="bike-name"><?= Html::encode($bike['title']) ?></h3>
                                    <p class="bike-spec"><?= Html::encode($bike['specs']) ?></p>
                                </div>
                                <div class="bike-photo-wrap">
                                    <?= Html::img($bike['img'], [
                                        'alt' => $bike['alt'],
                                        'class' => 'bike-photo',
                                        'width' => 172,
                                        'height' => 196,
                                    ]) ?>
                                </div>
                            </div>
                            <?= Html::a('Арендовать', ['/site/index', '#' => 'booking'], ['class' => 'bike-btn']) ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="steps-section" id="how-to-rent">
        <div class="container-narrow">
            <div class="steps-layout">
                <div class="steps-photo-wrap">
                    <?= Html::img('@web/images/how-to-rent.jpg', [
                        'alt' => 'Два велосипедиста едут по природной тропе',
                        'class' => 'steps-photo',
                        'width' => 580,
                        'height' => 508,
                    ]) ?>
                </div>
                <div class="steps-panel" id="steps-panel">
                    <div>
                        <h2 class="steps-title">Как арендовать</h2>
                        <ol class="steps-list">
                            <li class="step-row">
                                <span class="step-circle is-active" data-step-circle>1</span>
                                <div class="step-content">
                                    <h3 class="step-heading">Выберите маршрут и велосипед</h3>
                                    <p class="step-body">Познакомьтесь с популярными эко-тропами и моделями электровелосипедов, чтобы подобрать идеальный вариант для поездки.</p>
                                </div>
                            </li>
                            <li class="step-row">
                                <span class="step-circle" data-step-circle>2</span>
                                <div class="step-content">
                                    <h3 class="step-heading">Забронируйте онлайн</h3>
                                    <p class="step-body">Оставьте заявку на сайте, укажите удобное время аренды и адрес получения велосипеда.</p>
                                </div>
                            </li>
                            <li class="step-row">
                                <span class="step-circle" data-step-circle>3</span>
                                <div class="step-content">
                                    <h3 class="step-heading">Наслаждайтесь поездкой</h3>
                                    <p class="step-body">Получите подготовленный электровелосипед, следуйте по выбранному маршруту и получайте удовольствие от прогулки.</p>
                                </div>
                            </li>
                        </ol>
                    </div>
                    <div class="steps-pill-wrap">
                        <?= Html::a('Все этапы аренды', ['/site/index', '#' => 'booking'], ['class' => 'steps-pill']) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="banner-section" id="booking">
        <div class="container-wide">
            <div class="forest-banner" id="forest-banner">
                <?= Html::img('@web/images/route-forest.jpg', [
                    'alt' => '',
                    'class' => 'banner-bg',
                    'id' => 'banner-bg',
                    'aria-hidden' => 'true',
                    'width' => 1208,
                    'height' => 420,
                ]) ?>
                <div class="banner-scrim" aria-hidden="true"></div>
                <div class="banner-copy">
                    <h2 class="banner-heading">Готовы к прогулке<br>на свежем воздухе?</h2>
                    <p class="banner-text">Выберите электровелосипед, забронируйте онлайн<br>и отправляйтесь в путешествие по эко-тропам</p>
                    <?= Html::a('Смотреть', ['/site/index', '#' => 'fleet'], ['class' => 'banner-btn']) ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
$this->registerJs(<<<'JS'
(function () {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hasObserver = 'IntersectionObserver' in window;
    var revealElements = document.querySelectorAll('.reveal-adv, .reveal-fleet');

    if (reduceMotion || !hasObserver) {
        revealElements.forEach(function (element) {
            element.classList.add('is-visible');
        });
    }

    if (!reduceMotion && hasObserver) {
        function observeCards(selector, className, threshold, delay) {
            var target = document.querySelector(selector);
            if (!target) return;

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.querySelectorAll(className).forEach(function (card, index) {
                        card.style.transitionDelay = (index * delay) + 'ms';
                        card.classList.add('is-visible');
                    });
                    observer.unobserve(entry.target);
                });
            }, { threshold: threshold });

            observer.observe(target);
        }

        observeCards('.advantages-grid', '.reveal-adv', 0.15, 70);
        observeCards('.fleet-row', '.reveal-fleet', 0.12, 80);

        var stepsPanel = document.getElementById('steps-panel');
        if (stepsPanel) {
            var stepsObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.querySelectorAll('[data-step-circle]').forEach(function (circle, index) {
                        window.setTimeout(function () {
                            circle.classList.add('is-active');
                        }, index * 200);
                    });
                    stepsObserver.unobserve(entry.target);
                });
            }, { threshold: 0.25 });
            stepsObserver.observe(stepsPanel);
        }
    }

    if (reduceMotion) return;

    var banner = document.getElementById('forest-banner');
    var bannerBg = document.getElementById('banner-bg');
    if (banner && bannerBg) {
        var ticking = false;
        var updateParallax = function () {
            var rect = banner.getBoundingClientRect();
            var viewportHeight = window.innerHeight || 800;
            if (rect.bottom > 0 && rect.top < viewportHeight) {
                var centerOffset = (rect.top + rect.height / 2) - (viewportHeight / 2);
                var shift = Math.max(-44, Math.min(44, -centerOffset * 0.1));
                bannerBg.style.transform = 'translate3d(0, ' + shift.toFixed(1) + 'px, 0)';
            }
            ticking = false;
        };

        window.addEventListener('scroll', function () {
            if (ticking) return;
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }, { passive: true });
        updateParallax();
    }
})();
JS
);
?>

