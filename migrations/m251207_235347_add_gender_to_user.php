<?php

use yii\db\Migration;

class m251207_235347_add_gender_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->addColumn('{{%users}}', 'gender', $this->string(10)->null());
}

public function safeDown()
{
    $this->dropColumn('{{%users}}', 'gender');
}
}
