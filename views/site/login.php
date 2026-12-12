<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Вход';
?>
<div class="site-login auth-card">
    <h1 class="auth-title"><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'layout' => 'horizontal',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'col-md-3 col-form-label'],
            'inputOptions' => ['class' => 'col-md-9 form-control'],
            'errorOptions' => ['class' => 'offset-md-3 col-md-9 invalid-feedback'],
        ],
    ]); ?>

        <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

        <?= $form->field($model, 'password')->passwordInput() ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'template' => "<div class=\"offset-md-3 col-md-9 custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"offset-md-3 col-md-9\">{error}</div>",
        ]) ?>
        
        <div class="form-group row mb-0 mt-4">
            <div class="col-12">
                <?= Html::submitButton('Войти', ['class' => 'btn-mint auth-submit', 'name' => 'login-button']) ?>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 text-center auth-switch">
                Нет аккаунта? <?= Html::a('Зарегистрироваться', ['/site/signup']) ?>
            </div>
        </div>


    <?php ActiveForm::end(); ?>
</div>
