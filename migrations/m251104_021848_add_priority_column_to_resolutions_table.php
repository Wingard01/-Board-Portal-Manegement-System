<?php

use yii\db\Migration;

/**
 * Handles adding a priority column to the resolutions table.
 */
class m251104_021848_add_priority_column_to_resolutions_table extends Migration
{
    public function safeUp()
    {
        // Add a priority column with default value NORMAL
        $this->addColumn('{{%resolutions}}', 'priority', $this->string(20)->notNull()->defaultValue('NORMAL'));

        // Optional: create an index for faster lookups
        $this->createIndex(
            'idx-resolutions-priority',
            '{{%resolutions}}',
            'priority'
        );
    }

    public function safeDown()
    {
        $this->dropIndex(
            'idx-resolutions-priority',
            '{{%resolutions}}'
        );

        $this->dropColumn('{{%resolutions}}', 'priority');
    }
}
