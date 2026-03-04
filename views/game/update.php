<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Game $model */

$this->title = 'Edytuj: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Gry planszowe', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Edycja';
?>
<div class="game-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
