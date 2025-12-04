<?php

use yii\db\Migration;

class m251203_134824_add_version_to_apples extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%apples}}', 'version', $this->integer()->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251203_134824_add_version_to_apples cannot be reverted.\n";
        $this->dropColumn('{{%apples}}', 'version');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251203_134824_add_version_to_apples cannot be reverted.\n";

        return false;
    }
    */
}
