<?php

use yii\db\Migration;

class m261205_120002_create_bike_type_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%bike_type}}', [
            'id' => $this->primaryKey(),
            'type' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
        ], $tableOptions);

        $this->batchInsert('{{%bike_type}}', ['type', 'description'], [
            ['Городской', 'Комфортный электровелосипед с низкой рамой для парков и набережных'],
            ['Горный', 'Внедорожный электровелосипед с амортизацией для лесных эко-троп'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%bike_type}}');
    }
}
