<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%game}}`.
 */
class m260304_195122_create_game_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%game}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'min_players' => $this->integer()->notNull()->defaultValue(1),
            'max_players' => $this->integer()->notNull()->defaultValue(4),
            'year_published' => $this->integer(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'available_quantity' => $this->integer()->notNull()->defaultValue(1),
            'daily_rate' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'created_at' => $this->dateTime()->defaultExpression('NOW()'),
            'updated_at' => $this->dateTime()->defaultExpression('NOW()'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%game}}');
    }
}
