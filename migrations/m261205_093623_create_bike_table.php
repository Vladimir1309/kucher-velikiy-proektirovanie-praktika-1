<?php

use yii\db\Migration;

class m261205_120006_create_bike_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%bike}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'type_id' => $this->integer()->notNull(),
            'status_id' => $this->integer()->notNull(),
            'image' => $this->string(255)->null(),
        ], $tableOptions);

        $this->createIndex('idx-bike-type_id', '{{%bike}}', 'type_id');
        $this->createIndex('idx-bike-status_id', '{{%bike}}', 'status_id');

        $this->addForeignKey(
            'fk-bike-type_id',
            '{{%bike}}',
            'type_id',
            '{{%bike_type}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-bike-status_id',
            '{{%bike}}',
            'status_id',
            '{{%bike_status}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->batchInsert('{{%bike}}', ['name', 'type_id', 'status_id', 'image'], [
            ['Городской Classic', 1, 1, 'images/bike-city-black.jpg'],
            ['Горный Trail', 2, 2, 'images/bike-mountain.jpg'],
        ]);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-bike-status_id', '{{%bike}}');
        $this->dropForeignKey('fk-bike-type_id', '{{%bike}}');
        $this->dropIndex('idx-bike-status_id', '{{%bike}}');
        $this->dropIndex('idx-bike-type_id', '{{%bike}}');
        $this->dropTable('{{%bike}}');
    }
}
