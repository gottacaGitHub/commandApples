<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%apples}}`.
 */
class m251203_101953_create_apples_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%apples}}', [
            'id' => $this->primaryKey(),
            'color' => $this->string(32)->notNull(),
            'created_at' => $this->integer()->notNull()->comment('Дата появления'),
            'fell_at' => $this->integer()->null()->comment('Дата падения'),
            'status' => $this->tinyInteger()->notNull()->defaultValue(1)
                ->comment('1-на дереве, 2-упало, 3-гнилое'),
            'eaten_percent' => $this->decimal(5,2)->notNull()->defaultValue(0)
                ->comment('Сколько съели в %'),
            'size' => $this->decimal(3,2)->notNull()->defaultValue(1.00)
                ->comment('Оставшийся размер (0-1)'),
            'is_deleted' => $this->boolean()->notNull()->defaultValue(false),
            'updated_at' => $this->integer()->notNull(),
            'version' => $this->integer()->notNull()->defaultValue(0),
        ]);

        $this->createIndex('idx-apples-status', '{{%apples}}', 'status');
        $this->createIndex('idx-apples-is_deleted', '{{%apples}}', 'is_deleted');
		
	}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%apples}}');
    }
}
