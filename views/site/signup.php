<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\SignupForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Регистрация';
?>
<div class="site-signup auth-card">
    <h1 class="auth-title"><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin([
        'id' => 'signup-form',
        'layout' => 'horizontal',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'col-md-3 col-form-label'],
            'inputOptions' => ['class' => 'col-md-9 form-control'],
            'errorOptions' => ['class' => 'offset-md-3 col-md-9 invalid-feedback'],
        ],
    ]); ?>

        <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

        <?= $form->field($model, 'phone')->textInput(['placeholder' => '+79991234567']) ?>

        <?= $form->field($model, 'password')->passwordInput() ?>

        <div class="form-group row mb-0 mt-4">
            <div class="col-12">
                <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn-mint auth-submit', 'name' => 'signup-button']) ?>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 text-center auth-switch">
                Уже есть аккаунт? <?= Html::a('Войти', ['/site/login']) ?>
            </div>
        </div>


    <?php ActiveForm::end(); ?>
</div>
