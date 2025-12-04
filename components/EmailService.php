<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\MeetingParticipants;

class EmailService extends Component
{
    /**
     * Send meeting invitation emails to all participants
     */
    public function sendMeetingInvitations($meeting, $participants = null)
    {
        try {
            // If participants not provided, fetch them
            if ($participants === null) {
                $participants = MeetingParticipants::find()
                    ->where(['meeting_id' => $meeting->id])
                    ->all();
            }

            Yii::info("Found " . count($participants) . " participants for meeting {$meeting->id}");

            if (empty($participants)) {
                Yii::warning("No participants found for meeting {$meeting->id}");
                return 0;
            }

            $sentCount = 0;
            $failedEmails = [];
            
            foreach ($participants as $participant) {
                if ($this->sendMeetingInvitation($meeting, $participant)) {
                    $sentCount++;
                    Yii::info("Successfully sent invitation to: " . $participant->getParticipantEmail());
                } else {
                    $failedEmails[] = $participant->getParticipantEmail();
                    Yii::error("Failed to send invitation to: " . $participant->getParticipantEmail());
                }
            }

            // Log summary
            Yii::info("Email sending completed: {$sentCount} sent, " . count($failedEmails) . " failed");
            
            if (!empty($failedEmails)) {
                Yii::error("Failed emails: " . implode(', ', $failedEmails));
            }
            
            return $sentCount;
            
        } catch (\Exception $e) {
            Yii::error("Failed to send meeting invitations: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Send meeting update notifications
     */
    public function sendMeetingUpdates($meeting, $participants = null)
    {
        try {
            // If participants not provided, fetch them
            if ($participants === null) {
                $participants = MeetingParticipants::find()
                    ->where(['meeting_id' => $meeting->id])
                    ->all();
            }

            if (empty($participants)) {
                Yii::warning("No participants found for meeting {$meeting->id}");
                return 0;
            }

            $sentCount = 0;
            
            foreach ($participants as $participant) {
                if ($this->sendMeetingUpdate($meeting, $participant)) {
                    $sentCount++;
                }
            }
            
            return $sentCount;
            
        } catch (\Exception $e) {
            Yii::error("Failed to send meeting updates: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Send individual meeting invitation
     */
    private function sendMeetingInvitation($meeting, $participant)
    {
        try {
            $email = $participant->getParticipantEmail();
            $name = $participant->getParticipantName();
            
            if (empty($email)) {
                Yii::warning("No email address found for participant ID: {$participant->id}");
                return false;
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Yii::warning("Invalid email format for participant: {$email}");
                return false;
            }

            Yii::info("Composing invitation email for: {$email}");
            
            $message = Yii::$app->mailer->compose('meeting_invitation', [
                    'meeting' => $meeting,
                    'participant' => $participant,
                    'name' => $name,
                ])
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setTo([$email => $name])
                ->setSubject('Meeting Invitation: ' . $meeting->title);

            $result = $message->send();
            
            if ($result) {
                Yii::info("Invitation email sent successfully to: {$email}");
                // Update participant status
                $participant->status = MeetingParticipants::STATUS_INVITED;
                $participant->invitation_sent_at = date('Y-m-d H:i:s');
                $participant->save(false, ['status', 'invitation_sent_at']);
            } else {
                Yii::error("Invitation email send() returned false for: {$email}");
            }
            
            return $result;
            
        } catch (\Exception $e) {
            Yii::error("Failed to send invitation email to participant {$participant->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send individual meeting update
     */
    private function sendMeetingUpdate($meeting, $participant)
    {
        try {
            $email = $participant->getParticipantEmail();
            $name = $participant->getParticipantName();
            
            if (empty($email)) {
                Yii::warning("No email address found for participant ID: {$participant->id}");
                return false;
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Yii::warning("Invalid email format for participant: {$email}");
                return false;
            }

            Yii::info("Composing update email for: {$email}");
            
            $message = Yii::$app->mailer->compose('meeting_update', [
                    'meeting' => $meeting,
                    'participant' => $participant,
                    'name' => $name,
                ])
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setTo([$email => $name])
                ->setSubject('Meeting Updated: ' . $meeting->title);

            $result = $message->send();
            
            if ($result) {
                Yii::info("Update email sent successfully to: {$email}");
            } else {
                Yii::error("Update email send() returned false for: {$email}");
            }
            
            return $result;
            
        } catch (\Exception $e) {
            Yii::error("Failed to send update email to participant {$participant->id}: " . $e->getMessage());
            return false;
        }
    }
}