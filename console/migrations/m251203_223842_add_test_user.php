<?php

use yii\db\Migration;

class m251203_223842_add_test_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('{{%user}}', [
            'username' => 'bayer.hudson',
            'auth_key' => 'HP187Mvq7Mmm3CTU80dLkGmni_FUH_lR',
            'password_hash' => '$2y$13$EjaPFBnZOQsHdGuHI.xvhuDp1fHpo8hKRSk6yshqa9c5EG8s3C3lO', // password_0
            'password_reset_token' => 'ExzkCOaYc1L8IOBs4wdTGGbgNiG3Wz1I_1402312317',
            'email' => 'test@test.com',
            'status' => 10,
            'created_at' => 1402312317,
            'updated_at' => 1402312317,
            'verification_token' => null,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('{{%user}}', ['username' => 'bayer.hudson']);
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251203_223842_add_test_user cannot be reverted.\n";

        return false;
    }
    */
}
