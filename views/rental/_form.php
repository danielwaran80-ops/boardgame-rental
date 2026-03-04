<?php

use app\models\Rental;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $games */
/** @var array $customers */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="rental-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'game_id')->dropDownList($games, ['prompt' => '-- Wybierz grę --']) ?>

    <?= $form->field($model, 'customer_id')->dropDownList($customers, ['prompt' => '-- Wybierz klienta --']) ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'rental_date')->textInput(['type' => 'date']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'due_date')->textInput(['type' => 'date']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'status')->dropDownList(Rental::getStatusList()) ?>
        </div>
    </div>

    <?= $form->field($model, 'notes')->textarea(['rows' => 3]) ?>

    <div class="form-group">
        <?= Html::submitButton('Zapisz', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
