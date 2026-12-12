<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="rental-status-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Выберите пользователя'])->label('Пользователь') ?>
    <?php endif; ?>

    <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
