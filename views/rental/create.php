<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $games */
/** @var array $customers */

$this->title = 'Nowe wypożyczenie';
$this->params['breadcrumbs'][] = ['label' => 'Wypożyczenia', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'games' => $games,
        'customers' => $customers,
    ]) ?>

</div>
