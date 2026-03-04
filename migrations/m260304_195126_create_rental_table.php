<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%rental}}`.
 */
class m260304_195126_create_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%rental}}', [
            'id' => $this->primaryKey(),
            'game_id' => $this->integer()->notNull(),
            'customer_id' => $this->integer()->notNull(),
            'rental_date' => $this->date()->notNull(),
            'due_date' => $this->date()->notNull(),
            'return_date' => $this->date(),
            'status' => $this->string(20)->notNull()->defaultValue('active'),
            'total_cost' => $this->decimal(10, 2),
            'notes' => $this->text(),
            'created_at' => $this->dateTime()->defaultExpression('NOW()'),
            'updated_at' => $this->dateTime()->defaultExpression('NOW()'),
        ]);

        $this->addForeignKey(
            'fk-rental-game_id',
            '{{%rental}}',
            'game_id',
            '{{%game}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-rental-customer_id',
            '{{%rental}}',
            'customer_id',
            '{{%customer}}',
            'id',
            'CASCADE'
        );

        $this->createIndex('idx-rental-status', '{{%rental}}', 'status');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-rental-game_id', '{{%rental}}');
        $this->dropForeignKey('fk-rental-customer_id', '{{%rental}}');
        $this->dropTable('{{%rental}}');
    }
}
