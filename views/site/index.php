<?php

use app\models\Game;
use app\models\Customer;
use app\models\Rental;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Wypożyczalnia Gier Planszowych';

$totalGames = Game::find()->count();
$totalCustomers = Customer::find()->count();
$activeRentals = Rental::find()->where(['status' => Rental::STATUS_ACTIVE])->count();
$overdueRentals = Rental::find()->where(['status' => Rental::STATUS_OVERDUE])->count();
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Wypożyczalnia Gier Planszowych</h1>
        <p class="lead">System zarządzania wypożyczalnią gier planszowych</p>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-3 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= $totalGames ?></h3>
                        <p class="card-text">Gier w katalogu</p>
                        <?= Html::a('Zobacz gry', Url::to(['/game/index']), ['class' => 'btn btn-light btn-sm']) ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= $totalCustomers ?></h3>
                        <p class="card-text">Klientów</p>
                        <?= Html::a('Zobacz klientów', Url::to(['/customer/index']), ['class' => 'btn btn-light btn-sm']) ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3">
                <div class="card text-white bg-info">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= $activeRentals ?></h3>
                        <p class="card-text">Aktywnych wypożyczeń</p>
                        <?= Html::a('Zobacz wypożyczenia', Url::to(['/rental/index']), ['class' => 'btn btn-light btn-sm']) ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3">
                <div class="card text-white bg-danger">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= $overdueRentals ?></h3>
                        <p class="card-text">Zaległych zwrotów</p>
                        <?= Html::a('Zobacz wypożyczenia', Url::to(['/rental/index']), ['class' => 'btn btn-light btn-sm']) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Dodaj grę</h5>
                        <p class="card-text">Dodaj nową grę planszową do katalogu wypożyczalni.</p>
                        <?= Html::a('Dodaj grę', Url::to(['/game/create']), ['class' => 'btn btn-outline-primary']) ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Dodaj klienta</h5>
                        <p class="card-text">Zarejestruj nowego klienta w systemie.</p>
                        <?= Html::a('Dodaj klienta', Url::to(['/customer/create']), ['class' => 'btn btn-outline-success']) ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nowe wypożyczenie</h5>
                        <p class="card-text">Zarejestruj nowe wypożyczenie gry planszowej.</p>
                        <?= Html::a('Wypożycz', Url::to(['/rental/create']), ['class' => 'btn btn-outline-info']) ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
