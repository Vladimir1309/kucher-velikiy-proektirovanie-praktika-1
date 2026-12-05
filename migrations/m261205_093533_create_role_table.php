<?php

use yii\db\Migration;

class m261205_120001_create_role_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%role}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
        ], $tableOptions);

        $this->batchInsert('{{%role}}', ['name'], [
            ['Клиент'],
            ['Администратор'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%role}}');
    }
}
