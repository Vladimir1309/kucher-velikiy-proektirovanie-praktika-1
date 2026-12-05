<?php

use yii\db\Migration;

class m261205_120003_create_bike_status_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%bike_status}}', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ], $tableOptions);

        $this->batchInsert('{{%bike_status}}', ['status'], [
            ['Свободен'],
            ['В аренде'],
            ['На обслуживании'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%bike_status}}');
    }
}
