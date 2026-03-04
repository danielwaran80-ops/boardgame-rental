<?php

namespace app\controllers;

use app\models\Customer;
use app\models\Game;
use app\models\Rental;
use app\models\RentalSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RentalController implements the CRUD actions for Rental model.
 */
class RentalController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Rental models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Rental model.
     *
     * @param int $id
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Rental model.
     *
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Rental();
        $model->rental_date = date('Y-m-d');
        $model->due_date = date('Y-m-d', strtotime('+7 days'));

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            // Decrease available quantity
            $game = $model->game;
            if ($game !== null) {
                $game->available_quantity = max(0, $game->available_quantity - 1);
                $game->save(false);
            }
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'games' => $this->getGamesList(),
            'customers' => $this->getCustomersList(),
        ]);
    }

    /**
     * Updates an existing Rental model.
     *
     * @param int $id
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'games' => $this->getGamesList(),
            'customers' => $this->getCustomersList(),
        ]);
    }

    /**
     * Marks a rental as returned.
     *
     * @param int $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionReturn($id)
    {
        $model = $this->findModel($id);
        $model->status = Rental::STATUS_RETURNED;
        $model->return_date = date('Y-m-d');

        // Calculate total cost
        $rentalDate = new \DateTime($model->rental_date);
        $returnDate = new \DateTime($model->return_date);
        $days = max(1, $returnDate->diff($rentalDate)->days);
        $game = $model->game;
        if ($game !== null) {
            $model->total_cost = $days * $game->daily_rate;
            // Increase available quantity
            $game->available_quantity = min($game->quantity, $game->available_quantity + 1);
            $game->save(false);
        }

        $model->save(false);

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Deletes an existing Rental model.
     *
     * @param int $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // If rental was active, restore available quantity
        if ($model->status === Rental::STATUS_ACTIVE) {
            $game = $model->game;
            if ($game !== null) {
                $game->available_quantity = min($game->quantity, $game->available_quantity + 1);
                $game->save(false);
            }
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Rental model based on its primary key value.
     *
     * @param int $id
     * @return Rental the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Rental::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Nie znaleziono wypożyczenia.');
    }

    /**
     * Returns list of games for dropdown.
     *
     * @return array
     */
    private function getGamesList()
    {
        return ArrayHelper::map(Game::find()->orderBy('title')->all(), 'id', 'title');
    }

    /**
     * Returns list of customers for dropdown.
     *
     * @return array
     */
    private function getCustomersList()
    {
        return ArrayHelper::map(
            Customer::find()->orderBy('last_name, first_name')->all(),
            'id',
            function ($model) {
                return $model->last_name . ' ' . $model->first_name . ' (' . $model->email . ')';
            }
        );
    }
}
