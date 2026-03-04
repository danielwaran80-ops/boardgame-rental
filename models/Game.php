<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "game".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int $min_players
 * @property int $max_players
 * @property int|null $year_published
 * @property int $quantity
 * @property int $available_quantity
 * @property string $daily_rate
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Rental[] $rentals
 */
class Game extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%game}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['description'], 'string'],
            [['min_players', 'max_players', 'year_published', 'quantity', 'available_quantity'], 'integer'],
            [['daily_rate'], 'number'],
            [['title'], 'string', 'max' => 255],
            [['min_players'], 'default', 'value' => 1],
            [['max_players'], 'default', 'value' => 4],
            [['quantity', 'available_quantity'], 'default', 'value' => 1],
            [['daily_rate'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Tytuł',
            'description' => 'Opis',
            'min_players' => 'Min. graczy',
            'max_players' => 'Max. graczy',
            'year_published' => 'Rok wydania',
            'quantity' => 'Ilość',
            'available_quantity' => 'Dostępne',
            'daily_rate' => 'Stawka dzienna (zł)',
            'created_at' => 'Utworzono',
            'updated_at' => 'Zaktualizowano',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['game_id' => 'id']);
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
