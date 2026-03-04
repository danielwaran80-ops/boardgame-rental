<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $games */
/** @var array $customers */

$this->title = 'Edytuj wypożyczenie #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Wypożyczenia', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Wypożyczenie #' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Edycja';
?>
<div class="rental-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'games' => $games,
        'customers' => $customers,
    ]) ?>

</div>
