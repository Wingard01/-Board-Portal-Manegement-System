<?php

use yii\db\Migration;

/**
 * Class m231201_000001_add_google_calendar_fields_to_meetings
 *
 * Adds Google Calendar integration fields to the meetings table:
 * - google_calendar_event_id: stores the event ID from Google Calendar
 * - google_calendar_html_link: stores the HTML link to the event
 */
class m231201_000001_add_google_calendar_fields_to_meetings extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add Google Calendar Event ID
        $this->addColumn('{{%meetings}}', 'google_calendar_event_id', $this->string(255)->null()->comment('Google Calendar Event ID'));

        // Add Google Calendar HTML Link
        $this->addColumn('{{%meetings}}', 'google_calendar_html_link', $this->string(500)->null()->comment('Google Calendar Event HTML Link'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Remove Google Calendar fields if migration is reverted
        $this->dropColumn('{{%meetings}}', 'google_calendar_html_link');
        $this->dropColumn('{{%meetings}}', 'google_calendar_event_id');
    }
}
