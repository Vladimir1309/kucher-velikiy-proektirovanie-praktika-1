<?php

use yii\db\Migration;

class m261205_120004_create_rental_status_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%rental_status}}', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ], $tableOptions);

        $this->batchInsert('{{%rental_status}}', ['status'], [
            ['Активна'],
            ['Завершена'],
            ['Отменена'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%rental_status}}');
    }
}
