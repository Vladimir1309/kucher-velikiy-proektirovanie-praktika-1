<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var yii\widgets\ActiveForm $form */

// /** @var array $bikes */
// /** @var array $statuses */
// /** @var array $types */
?>

<div class="bike-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя'])->label('Пользователь') ?>
    <?php endif; ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'type_id')->dropDownList(
        $types, ['prompt' => 'Выберите тип']
    )->label('Тип электровелосипеда') ?>

    <?= $form->field($model, 'status_id')->dropDownList(
        $statuses, ['prompt' => 'Выберите статус']
    )->label('Статус велосипеда') ?>

    <?= $form->field($model, 'image')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
