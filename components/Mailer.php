<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\helpers\ArrayHelper;

class Mailer extends Component
{
    /**
     * Send meeting notification email
     */
    public function sendMeetingNotification($meeting, $type = 'creation')
    {
        $participantEmails = $meeting->getParticipantEmails();
        
        if (empty($participantEmails)) {
            Yii::warning('No participant emails found for meeting: ' . $meeting->id);
            return false;
        }

        $sentCount = 0;
        foreach ($participantEmails as $email) {
            if ($this->sendSingleMeetingEmail($email, $meeting, $type)) {
                $sentCount++;
            }
        }

        Yii::info("Sent {$sentCount} meeting notification emails for meeting: " . $meeting->id);
        return $sentCount > 0;
    }

    /**
     * Send email to a single recipient
     */
    private function sendSingleMeetingEmail($email, $meeting, $type)
    {
        try {
            $subject = $this->getMeetingSubject($meeting, $type);
            $htmlBody = $this->renderMeetingEmailTemplate($meeting, $type);

            $message = Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setSubject($subject)
                ->setHtmlBody($htmlBody);

            if ($message->send()) {
                Yii::info("Meeting notification sent to: {$email}");
                return true;
            } else {
                Yii::error("Failed to send meeting notification to: {$email}");
                return false;
            }
        } catch (\Exception $e) {
            Yii::error("Error sending email to {$email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get email subject based on type
     */
    private function getMeetingSubject($meeting, $type)
    {
        $prefix = $type === 'creation' ? 'Meeting Invitation' : 'Meeting Updated';
        return "{$prefix}: {$meeting->title}";
    }

    /**
     * Render email template
     */
    private function renderMeetingEmailTemplate($meeting, $type)
    {
        $actionText = $type === 'creation' ? 'scheduled' : 'updated';
        $actionVerb = $type === 'creation' ? 'invited' : 'updated';
        
        $calendarLink = $meeting->google_calendar_event_id ? 
            ($meeting->google_calendar_html_link ?? '#') : '#';

        return "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='utf-8'>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                    .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 5px 5px; }
                    .meeting-details { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #007bff; }
                    .button { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                    .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 0.9em; }
                </style>
            </head>
            <body>
                <div class='header'>
                    <h1>Meeting {$actionText}</h1>
                </div>
                <div class='content'>
                    <p>Hello,</p>
                    <p>You have been {$actionVerb} to a meeting in the Board Portal system.</p>
                    
                    <div class='meeting-details'>
                        <h3 style='margin-top: 0; color: #007bff;'>{$meeting->title}</h3>
                        <p><strong>📅 Date & Time:</strong> " . Yii::$app->formatter->asDatetime($meeting->start_time) . "</p>
                        <p><strong>⏰ End Time:</strong> " . Yii::$app->formatter->asDatetime($meeting->end_time) . "</p>
                        <p><strong>📍 Location:</strong> {$meeting->location}</p>
                        " . (!empty($meeting->description) ? "<p><strong>📝 Description:</strong> {$meeting->description}</p>" : "") . "
                    </div>

                    " . ($calendarLink !== '#' ? "
                    <p>
                        <a href='{$calendarLink}' class='button'>View in Google Calendar</a>
                    </p>
                    " : "") . "

                    <p>Please make sure to attend the meeting on time.</p>
                    
                    <div class='footer'>
                        <p>This is an automated notification from " . Yii::$app->params['senderName'] . ".</p>
                        <p>If you believe you received this email in error, please contact the meeting organizer.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
    }

    /**
     * Send custom notification (for manual sending)
     */
    public function sendCustomNotification($meeting, $subject, $message)
    {
        $participantEmails = $meeting->getParticipantEmails();
        
        if (empty($participantEmails)) {
            return false;
        }

        $sentCount = 0;
        foreach ($participantEmails as $email) {
            if ($this->sendSingleCustomEmail($email, $meeting, $subject, $message)) {
                $sentCount++;
            }
        }

        return $sentCount > 0;
    }

    private function sendSingleCustomEmail($email, $meeting, $subject, $customMessage)
    {
        try {
            $htmlBody = $this->renderCustomEmailTemplate($meeting, $customMessage);

            $message = Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setSubject($subject)
                ->setHtmlBody($htmlBody);

            return $message->send();
        } catch (\Exception $e) {
            Yii::error("Error sending custom email to {$email}: " . $e->getMessage());
            return false;
        }
    }

    private function renderCustomEmailTemplate($meeting, $customMessage)
    {
        return "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='utf-8'>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                    .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 5px 5px; }
                    .meeting-details { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #007bff; }
                    .custom-message { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #ffc107; }
                    .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 0.9em; }
                </style>
            </head>
            <body>
                <div class='header'>
                    <h1>Meeting Update</h1>
                </div>
                <div class='content'>
                    <p>Hello,</p>
                    
                    <div class='meeting-details'>
                        <h3 style='margin-top: 0; color: #007bff;'>{$meeting->title}</h3>
                        <p><strong>📅 Date & Time:</strong> " . Yii::$app->formatter->asDatetime($meeting->start_time) . "</p>
                        <p><strong>📍 Location:</strong> {$meeting->location}</p>
                    </div>

                    <div class='custom-message'>
                        <h4 style='margin-top: 0; color: #856404;'>Message from Organizer:</h4>
                        <p>{$customMessage}</p>
                    </div>
                    
                    <div class='footer'>
                        <p>This is an automated notification from " . Yii::$app->params['senderName'] . ".</p>
                    </div>
                </div>
            </body>
            </html>
        ";
    }
        /**
     * Send document updated email notification
     */
    public function sendDocumentUpdatedNotification($document, $meeting = null, $updater = null)
    {
        $users = \app\models\Users::find()
            ->where(['company_id' => $document->company_id])
            ->andWhere(['OR',
                ['status' => 10],
                ['status' => 'active'],
                ['status' => '10']
            ])
            ->all();

        if (empty($users)) {
            Yii::warning('No users found for document email notification');
            return false;
        }

        $sentCount = 0;
        foreach ($users as $user) {
            // skip updater
            if ($updater && $user->id == $updater->id) {
                continue;
            }

            if (empty($user->email)) {
                continue;
            }

            if ($this->sendSingleDocumentUpdatedEmail($user->email, $document, $meeting, $updater)) {
                $sentCount++;
            }
        }

        Yii::info("Sent {$sentCount} document update emails", __METHOD__);
        return $sentCount > 0;
    }

    /**
     * Send document update email to one user
     */
    private function sendSingleDocumentUpdatedEmail($email, $document, $meeting, $updater)
    {
        try {
            $subject = 'Document Uploaded: ' . $document->file_name;
            $htmlBody = $this->renderDocumentUpdatedTemplate($document, $meeting, $updater);

            return Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setSubject($subject)
                ->setHtmlBody($htmlBody)
                ->send();

        } catch (\Exception $e) {
            Yii::error("Document email error to {$email}: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }

    /**
     * Render document updated email template
     */
    private function renderDocumentUpdatedTemplate($document, $meeting, $updater)
    {
        $updaterName = $updater ? $updater->username : 'A user';
        $documentUrl = Yii::$app->urlManager->createAbsoluteUrl([
            'documents/view',
            'id' => $document->id
        ]);

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; background:#f4f6f8; padding:20px; }
                .card { background:#fff; padding:20px; border-radius:6px; max-width:600px; margin:auto; }
                .header { font-size:20px; color:#0d6efd; margin-bottom:10px; }
                .btn { display:inline-block; padding:10px 15px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:4px; }
                .footer { margin-top:20px; font-size:12px; color:#777; }
            </style>
        </head>
        <body>
            <div class='card'>
                <div class='header'>📄 Document Uploaded</div>

                <p><strong>{$updaterName}</strong> upLoaded a document.</p>

                <p><strong>File:</strong> {$document->file_name}</p>
                " . ($meeting ? "<p><strong>Meeting:</strong> {$meeting->title}</p>" : "") . "

                <p>
                    <a href='{$documentUrl}' class='btn'> Login into Board portal to  view the  uploaded document</a>
                </p>

                <div class='footer'>
                    This is an automated notification from " . Yii::$app->params['senderName'] . ".
                </div>
            </div>
        </body>
        </html>";
    }

}