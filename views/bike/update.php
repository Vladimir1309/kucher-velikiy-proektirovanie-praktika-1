<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = 'Редактировать велосипед';
$this->params['breadcrumbs'][] = ['label' => 'Велосипеды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="bike-update">

<h1><?= Html::encode($this->title) ?></h1>


 <?= $this->render('_form', [
    'model' => $model,
    'types' => $types,
    'statuses' => $statuses,
    // 'image' => $images,
]); ?>

</div>
