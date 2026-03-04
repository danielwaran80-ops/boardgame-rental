<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "rental".
 *
 * @property int $id
 * @property int $game_id
 * @property int $customer_id
 * @property string $rental_date
 * @property string $due_date
 * @property string|null $return_date
 * @property string $status
 * @property string|null $total_cost
 * @property string|null $notes
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Game $game
 * @property Customer $customer
 */
class Rental extends ActiveRecord
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_RETURNED = 'returned';
    public const STATUS_OVERDUE = 'overdue';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%rental}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['game_id', 'customer_id', 'rental_date', 'due_date'], 'required'],
            [['game_id', 'customer_id'], 'integer'],
            [['rental_date', 'due_date', 'return_date'], 'safe'],
            [['total_cost'], 'number'],
            [['notes'], 'string'],
            [['status'], 'string', 'max' => 20],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['status'], 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_RETURNED, self::STATUS_OVERDUE]],
            [['game_id'], 'exist', 'skipOnError' => true, 'targetClass' => Game::class, 'targetAttribute' => ['game_id' => 'id']],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'game_id' => 'Gra',
            'customer_id' => 'Klient',
            'rental_date' => 'Data wypożyczenia',
            'due_date' => 'Termin zwrotu',
            'return_date' => 'Data zwrotu',
            'status' => 'Status',
            'total_cost' => 'Koszt (zł)',
            'notes' => 'Uwagi',
            'created_at' => 'Utworzono',
            'updated_at' => 'Zaktualizowano',
        ];
    }

    /**
     * Gets query for [[Game]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGame()
    {
        return $this->hasOne(Game::class, ['id' => 'game_id']);
    }

    /**
     * Gets query for [[Customer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomer()
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    /**
     * Returns status labels.
     *
     * @return array
     */
    public static function getStatusList()
    {
        return [
            self::STATUS_ACTIVE => 'Aktywne',
            self::STATUS_RETURNED => 'Zwrócone',
            self::STATUS_OVERDUE => 'Zaległe',
        ];
    }

    /**
     * Returns the label for the current status.
     *
     * @return string
     */
    public function getStatusLabel()
    {
        $list = self::getStatusList();
        return $list[$this->status] ?? $this->status;
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $this->updated_at = date('Y-m-d H:i:s');
            if ($insert) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            return true;
        }
        return false;
    }
}
