<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Административная панель';
?>
<div class="admin-index">
    <h1 class="section-heading mb-2"><?= Html::encode($this->title) ?></h1>
    <p class="text-muted mb-4">Выберите раздел для управления системой:</p>

    <h5 class="admin-group-title">Основные разделы</h5>
    <div class="admin-grid mb-5">
        <?= Html::a(
            '<span class="admin-card-title">Заявки на аренду</span><span class="admin-card-desc">Просмотр, подтверждение и управление бронированиями</span>',
            ['/rental/index'],
            ['class' => 'admin-card admin-card-primary']
        ) ?>

        <?= Html::a(
            '<span class="admin-card-title">Пользователи</span><span class="admin-card-desc">Клиенты, администраторы и назначение ролей</span>',
            ['/user/index'],
            ['class' => 'admin-card admin-card-primary']
        ) ?>

        <?= Html::a(
            '<span class="admin-card-title">Велосипеды</span><span class="admin-card-desc">Каталог моделей, фото и текущие статусы</span>',
            ['/bike/index'],
            ['class' => 'admin-card admin-card-primary']
        ) ?>
    </div>

    <h5 class="admin-group-title">Справочники</h5>
    <div class="admin-grid">
        <?= Html::a(
            '<span class="admin-card-title">Типы велосипедов</span><span class="admin-card-desc">Категории и характеристики моделей</span>',
            ['/bike-type/index'],
            ['class' => 'admin-card']
        ) ?>

        <?= Html::a(
            '<span class="admin-card-title">Статусы велосипедов</span><span class="admin-card-desc">Доступен, в аренде, на обслуживании</span>',
            ['/bike-status/index'],
            ['class' => 'admin-card']
        ) ?>

        <?= Html::a(
            '<span class="admin-card-title">Статусы аренды</span><span class="admin-card-desc">Этапы обработки заявок клиентов</span>',
            ['/rental-status/index'],
            ['class' => 'admin-card']
        ) ?>

        <?= Html::a(
            '<span class="admin-card-title">Роли</span><span class="admin-card-desc">Уровни доступа в системе</span>',
            ['/role/index'],
            ['class' => 'admin-card']
        ) ?>
    </div>
</div>
