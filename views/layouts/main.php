<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? 'Аренда электровелосипедов для велопрогулок по эко-тропам']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100 eco-body">
    
<?php $this->beginBody() ?>

<header id="header" class="site-header">
    <div class="header-container">
        <nav class="nav-bar" aria-label="Основная навигация">
            <?= Html::a(
                '<svg class="brand-mark" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#326534"/><path d="M13.2 5.5 8.2 13h3.6l-.9 5.5 5-7.5h-3.6l.9-5.5z" fill="#fff"/><path d="M5.5 9.2a7 7 0 0 1 2.2-2.8" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg><span>ЭкоБайк</span>',
                Yii::$app->homeUrl,
                ['class' => 'brand', 'encode' => false]
            ) ?>

            <button class="nav-toggle" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="primary-nav">
                <span></span><span></span><span></span>
            </button>

            <div class="nav-content" id="primary-nav">
                <ul class="nav-links">
                    <li><?= Html::a('Маршруты', ['/', '#' => 'trails'], ['class' => 'nav-link']) ?></li>
                    <li><?= Html::a('Каталог', ['/', '#' => 'fleet'], ['class' => 'nav-link']) ?></li>
                    <li><?= Html::a('Как арендовать', ['/', '#' => 'how-to-rent'], ['class' => 'nav-link']) ?></li>
                    <li><?= Html::a('Контакты', ['/', '#' => 'contacts'], ['class' => 'nav-link']) ?></li>
                    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
                        <li><?= Html::a('Админ-панель', ['/admin/index'], ['class' => 'nav-link']) ?></li>
                    <?php endif; ?> 
                </ul>

                <div class="nav-actions">
                <?= Html::a('Забронировать', ['/rental/create'], ['class' => 'btn-mint']) ?>
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Войти', ['/site/login'], ['class' => 'btn-outline']) ?>
                    <?= Html::a('Регистрация', ['/site/signup'], ['class' => 'btn-outline']) ?>
                <?php else: ?>
                        <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'nav-logout']) ?>
                        <?= Html::submitButton(
                            'Выйти (' . Html::encode(Yii::$app->user->identity->email) . ')',
                            ['class' => 'btn-outline']
                        ) ?>
                        <?= Html::endForm() ?>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</header>

<main id="main" class="flex-shrink-0 eco-main" role="main">
    <?php if (Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index'): ?>
        <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
            <?php foreach ((array)$messages as $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
                    <?= Html::encode($message) ?>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <?= $content ?>
    <?php else: ?>
        <div class="container py-5 mt-4">
            <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'homeLink' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin())
                    ? ['label' => 'Главная', 'url' => ['/admin/index']]
                    : ['label' => 'Главная', 'url' => Yii::$app->homeUrl],
                'links' => $this->params['breadcrumbs'],
            ]) ?>
            <?php endif ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    <?php endif; ?>
</main>

<footer id="contacts" class="footer mt-auto eco-footer">
    <div class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-5 col-md-6">
                <div class="eco-footer-brand mb-3">
                    <span class="eco-logo-dot"></span> ЭкоБайк
                </div>
                <p class="eco-footer-text mb-3">
                    Аренда современных электровелосипедов для спокойных и экологичных прогулок по живописным парковым и лесным маршрутам.
                </p>
                <p class="eco-footer-copy mb-0">&copy; <?= date('Y') ?> ЭкоБайк. Все права защищены.</p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="eco-footer-heading">Навигация</h5>
                <ul class="list-unstyled eco-footer-links">
                    <li><?= Html::a('Каталог', ['/', '#' => 'fleet']) ?></li>
                    <li><?= Html::a('Маршруты', ['/', '#' => 'routes']) ?></li>
                    <li><?= Html::a('Как арендовать', ['/', '#' => 'how-to-rent']) ?></li>
                    <li><?= Html::a('Контакты', ['/', '#' => 'eco-footer-heading']) ?></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12">
                <h5 class="eco-footer-heading">Контакты</h5>
                <ul class="list-unstyled eco-footer-contacts">
                    <li>Телефон: <a href="tel:+74951234567">+7 (495) 123-45-67</a></li>
                    <li>Email: <a href="mailto:info@ecobike-demo.local">info@ecobike-demo.local</a></li>
                    <li>Режим работы: Ежедневно с 09:00 до 21:00</li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<?php
$this->registerJs(<<<'JS'
(function () {
    var navBar = document.querySelector('.nav-bar');
    var brand = document.querySelector('.brand');
    var navActions = document.querySelector('.nav-actions');
    var toggle = document.querySelector('.nav-toggle');
    var menu = document.getElementById('primary-nav');

    function checkHeaderFit() {
        if (!navBar || !brand || !navActions) return;
        navBar.classList.remove('is-mobile');

        var leftMargin = brand.getBoundingClientRect().left;
        var rightMargin = document.documentElement.clientWidth - navActions.getBoundingClientRect().right;
        var minSideGap = Math.max(leftMargin, 24);

        if (rightMargin < minSideGap  - 2) {
            navBar.classList.add('is-mobile');
        } else if (toggle && menu) {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Открыть меню');
            menu.classList.remove('is-open');
        }
    }

    window.addEventListener('resize', checkHeaderFit);
    window.addEventListener('load', checkHeaderFit);
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(checkHeaderFit);
    }
    checkHeaderFit();

    if (!toggle || !menu) return;

    toggle.addEventListener('click', function () {
        var isOpen = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Открыть меню' : 'Закрыть меню');
        menu.classList.toggle('is-open', !isOpen);
    });

    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Открыть меню');
            menu.classList.remove('is-open');
        });
    });
})();
JS
);
?>


<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>