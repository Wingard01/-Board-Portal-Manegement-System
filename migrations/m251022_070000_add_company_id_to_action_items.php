<?php

use yii\db\Migration;

class m251022_070000_add_company_id_to_action_items extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%action_items}}', 'company_id', $this->integer()->null());
        $this->addForeignKey(
            'fk_action_items_company',
            '{{%action_items}}',
            'company_id',
            '{{%companies}}', // ✅ changed from company → companies
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_action_items_company', '{{%action_items}}');
        $this->dropColumn('{{%action_items}}', 'company_id');
    }
}
