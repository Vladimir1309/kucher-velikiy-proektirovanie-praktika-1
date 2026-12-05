<?php

use yii\db\Migration;

class m261205_120005_create_user_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci ENGINE=InnoDB';

        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'role_id' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-user-role_id', '{{%user}}', 'role_id');

        $this->addForeignKey(
            'fk-user-role_id',
            '{{%user}}',
            'role_id',
            '{{%role}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->insert('{{%user}}', [
            'email' => 'client@ecobike.ru',
            'password_hash' => '$2y$13$demoHashStringForTesting1234567890',
            'phone' => '+79991234567',
            'role_id' => 1,
        ]);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-user-role_id', '{{%user}}');
        $this->dropIndex('idx-user-role_id', '{{%user}}');
        $this->dropTable('{{%user}}');
    }
}
