<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

$this->title = 'Редактировать бронь';
$this->params['breadcrumbs'][] = ['label' => 'Бронь', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="rental-update">

    <h1><?= Html::encode($this->title) ?></h1>


     <?= $this->render('_form', [
        'model' => $model,
        'bikes' => $bikes,
        'statuses' => $statuses,
        'users' => $users,
    ]); ?>

</div>
