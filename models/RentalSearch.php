<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * RentalSearch represents the model behind the search form of `app\models\Rental`.
 */
class RentalSearch extends Rental
{
    /**
     * @var string search by game title
     */
    public $gameTitle;

    /**
     * @var string search by customer name
     */
    public $customerName;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'game_id', 'customer_id'], 'integer'],
            [['rental_date', 'due_date', 'return_date', 'status', 'notes', 'gameTitle', 'customerName'], 'safe'],
            [['total_cost'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied.
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Rental::find()->joinWith(['game', 'customer']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'rental.id' => $this->id,
            'game_id' => $this->game_id,
            'customer_id' => $this->customer_id,
            'rental_date' => $this->rental_date,
            'due_date' => $this->due_date,
            'return_date' => $this->return_date,
        ]);

        $query->andFilterWhere(['like', 'rental.status', $this->status]);
        $query->andFilterWhere(['like', 'game.title', $this->gameTitle]);
        $query->andFilterWhere(['like', 'CONCAT(customer.first_name, " ", customer.last_name)', $this->customerName]);

        return $dataProvider;
    }
}
