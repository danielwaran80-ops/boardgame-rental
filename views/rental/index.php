<?php

use app\models\Rental;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RentalSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Wypożyczenia';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nowe wypożyczenie', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'game_id',
                'label' => 'Gra',
                'value' => function ($model) {
                    return $model->game ? $model->game->title : '-';
                },
            ],
            [
                'attribute' => 'customer_id',
                'label' => 'Klient',
                'value' => function ($model) {
                    return $model->customer ? $model->customer->fullName : '-';
                },
            ],
            'rental_date',
            'due_date',
            'return_date',
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->statusLabel;
                },
                'filter' => Rental::getStatusList(),
                'contentOptions' => function ($model) {
                    $class = '';
                    if ($model->status === Rental::STATUS_ACTIVE) {
                        $class = 'text-primary';
                    } elseif ($model->status === Rental::STATUS_RETURNED) {
                        $class = 'text-success';
                    } elseif ($model->status === Rental::STATUS_OVERDUE) {
                        $class = 'text-danger';
                    }
                    return ['class' => $class];
                },
            ],
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Rental $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]); ?>

</div>
