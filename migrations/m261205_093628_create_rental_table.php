<?php

use yii\db\Migration;

class m261205_120007_create_rental_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%rental}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'bike_id' => $this->integer()->notNull(),
            'start_time' => $this->dateTime()->notNull(),
            'end_time' => $this->dateTime()->notNull(),
            'status_id' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-rental-user_id', '{{%rental}}', 'user_id');
        $this->createIndex('idx-rental-bike_id', '{{%rental}}', 'bike_id');
        $this->createIndex('idx-rental-status_id', '{{%rental}}', 'status_id');

        $this->addForeignKey(
            'fk-rental-user_id',
            '{{%rental}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-rental-bike_id',
            '{{%rental}}',
            'bike_id',
            '{{%bike}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-rental-status_id',
            '{{%rental}}',
            'status_id',
            '{{%rental_status}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->insert('{{%rental}}', [
            'user_id' => 1,
            'bike_id' => 2,
            'start_time' => '2026-12-05 12:00:00',
            'end_time' => '2026-12-05 14:00:00',
            'status_id' => 1,
        ]);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-rental-status_id', '{{%rental}}');
        $this->dropForeignKey('fk-rental-bike_id', '{{%rental}}');
        $this->dropForeignKey('fk-rental-user_id', '{{%rental}}');
        $this->dropIndex('idx-rental-status_id', '{{%rental}}');
        $this->dropIndex('idx-rental-bike_id', '{{%rental}}');
        $this->dropIndex('idx-rental-user_id', '{{%rental}}');
        $this->dropTable('{{%rental}}');
    }
}
