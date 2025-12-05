<?php

use yii\db\Migration;

/**
 * Class m251026_020000_add_google_calendar_fields_to_meetings
 *
 * Adds Google Calendar integration fields to the `meetings` table:
 * - `google_calendar_event_id`: stores the event ID from Google Calendar
 * - `google_calendar_html_link`: stores the HTML link to the event
 * Also adds an index on `google_calendar_event_id`.
 */
class m251026_020000_add_google_calendar_fields_to_meetings extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $db = Yii::$app->db;
        $tableName = '{{%meetings}}';

        // Get current columns
        $columns = $db->getTableSchema($tableName)->columns;

        // Add google_calendar_event_id if it doesn't exist
        if (!isset($columns['google_calendar_event_id'])) {
            $this->addColumn($tableName, 'google_calendar_event_id', $this->string(255)->null()->comment('Google Calendar Event ID'));
        }

        // Add google_calendar_html_link if it doesn't exist
        if (!isset($columns['google_calendar_html_link'])) {
            $this->addColumn($tableName, 'google_calendar_html_link', $this->string(500)->null()->comment('Google Calendar Event HTML Link'));
        }

        // Create index on google_calendar_event_id
        try {
            $this->createIndex(
                'idx-meetings-google_calendar_event_id',
                $tableName,
                'google_calendar_event_id'
            );
        } catch (\Exception $e) {
            Yii::error('Index creation failed: ' . $e->getMessage());
        }

        echo "Google Calendar fields added successfully.\n";
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $tableName = '{{%meetings}}';

        // Drop index
        try {
            $this->dropIndex('idx-meetings-google_calendar_event_id', $tableName);
        } catch (\Exception $e) {
            Yii::error('Index drop failed: ' . $e->getMessage());
        }

        // Drop columns
        try {
            $this->dropColumn($tableName, 'google_calendar_html_link');
            $this->dropColumn($tableName, 'google_calendar_event_id');
        } catch (\Exception $e) {
            Yii::error('Column drop failed: ' . $e->getMessage());
        }

        echo "Google Calendar fields removed successfully.\n";
    }
}
