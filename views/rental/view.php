<?php

use app\models\Rental;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */

$this->title = 'Wypożyczenie #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Wypożyczenia', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rental-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Edytuj', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if ($model->status === Rental::STATUS_ACTIVE): ?>
            <?= Html::a('Zwróć grę', ['return', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => 'Czy na pewno chcesz oznaczyć tę grę jako zwróconą?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?= Html::a('Usuń', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Czy na pewno chcesz usunąć to wypożyczenie?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'game_id',
                'value' => $model->game ? $model->game->title : '-',
            ],
            [
                'attribute' => 'customer_id',
                'value' => $model->customer ? $model->customer->fullName : '-',
            ],
            'rental_date',
            'due_date',
            'return_date',
            [
                'attribute' => 'status',
                'value' => $model->statusLabel,
            ],
            [
                'attribute' => 'total_cost',
                'value' => $model->total_cost ? number_format($model->total_cost, 2) . ' zł' : '-',
            ],
            'notes:ntext',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
