<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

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

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => '<span class="eco-logo-dot"></span> ЭкоБайк',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar navbar-expand-lg navbar-eco fixed-top'],
    ]);

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav mx-auto mb-2 mb-lg-0'],
        'items' => [
            ['label' => 'Главная', 'url' => ['/site/index']],
            ['label' => 'Маршруты и эко-тропы', 'url' => ['/site/index', '#' => 'routes']],            
            ['label' => 'Каталог велосипедов', 'url' => ['/site/index', '#' => 'fleet']], // Внутренняя страница Yii2
            ['label' => 'Как арендовать', 'url' => ['/site/index', '#' => 'how-to-rent']],
            ['label' => 'Контакты', 'url' => ['/site/contact']],
        ],
    ]);

    echo '<div class="d-flex gap-2 align-items-center">';
    echo Html::a('Забронировать', ['/site/contact'], ['class' => 'btn btn-eco-accent btn-sm px-3']);
    if (Yii::$app->user->isGuest) {
        echo Html::a('Войти', ['/site/login'], ['class' => 'btn btn-eco-outline btn-sm px-3']);
    } else {
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline'])
            . Html::submitButton(
                'Выйти (' . Html::encode(Yii::$app->user->identity->username) . ')',
                ['class' => 'btn btn-eco-outline btn-sm px-3']
            )
            . Html::endForm();
    }
    echo '</div>';

    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0 eco-main" role="main">
    <?php if (Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index'): ?>
        <?= $content ?>
    <?php else: ?>
        <div class="container py-5 mt-4">
            <?php if (!empty($this->params['breadcrumbs'])): ?>
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            <?php endif ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    <?php endif; ?>
</main>

<footer id="footer" class="footer mt-auto eco-footer">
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
                    <li><?= Html::a('Каталог', ['/site/about']) ?></li>
                    <li><?= Html::a('Маршруты', ['/site/index', '#' => 'routes']) ?></li>
                    <li><?= Html::a('Как арендовать', ['/site/index', '#' => 'how-to-rent']) ?></li>
                    <li><?= Html::a('Контакты', ['/site/contact']) ?></li>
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

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>