<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Game $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="game-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'min_players')->textInput() ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'max_players')->textInput() ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'year_published')->textInput() ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'daily_rate')->textInput(['type' => 'number', 'step' => '0.01']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'quantity')->textInput() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'available_quantity')->textInput() ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Zapisz', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
