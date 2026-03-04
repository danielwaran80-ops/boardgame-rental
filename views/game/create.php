<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Game $model */

$this->title = 'Dodaj grę';
$this->params['breadcrumbs'][] = ['label' => 'Gry planszowe', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="game-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
