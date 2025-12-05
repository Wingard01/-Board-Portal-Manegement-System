<?php

use yii\db\Migration;

/**
 * Handles adding column `google_calendar_event_id` to table `{{%meetings}}`.
 */
class m251025_235831_add_google_calendar_event_id_to_meetings extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add the new column to the 'meetings' table, right after 'status'
        $this->addColumn('{{%meetings}}', 'google_calendar_event_id', $this->string(255)->null()->after('status'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Remove the column if the migration is reverted
        $this->dropColumn('{{%meetings}}', 'google_calendar_event_id');
    }
}
