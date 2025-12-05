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
    public function sendMeetingInvitations($meeting)
    {
        try {
            // Get all participants for this meeting
            $participants = MeetingParticipants::find()
                ->where(['meeting_id' => $meeting->id])
                ->with('user') // Eager load user relation if exists
                ->all();

            Yii::info("Found " . count($participants) . " participants for meeting {$meeting->id}");

            if (empty($participants)) {
                Yii::warning("No participants found for meeting {$meeting->id}");
                return 0;
            }

            $sentCount = 0;
            $failedCount = 0;
            
            foreach ($participants as $participant) {
                if ($this->sendMeetingInvitation($meeting, $participant)) {
                    $sentCount++;
                    Yii::info("Successfully sent invitation to: " . $this->getParticipantEmail($participant));
                } else {
                    $failedCount++;
                    Yii::error("Failed to send invitation to: " . $this->getParticipantEmail($participant));
                }
            }

            Yii::info("Email sending completed: {$sentCount} sent, {$failedCount} failed");
            return $sentCount;
            
        } catch (\Exception $e) {
            Yii::error("Failed to send meeting invitations: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Send individual meeting invitation
     */
    private function sendMeetingInvitation($meeting, $participant)
    {
        try {
            $email = $this->getParticipantEmail($participant);
            
            if (empty($email)) {
                Yii::warning("No email address found for participant ID: {$participant->id}");
                return false;
            }

            Yii::info("Composing email for: {$email}");
            
            $message = Yii::$app->mailer->compose('meeting_invitation', [
                    'meeting' => $meeting,
                    'participant' => $participant,
                ])
                ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name . ' System'])
                ->setTo($email)
                ->setSubject('Meeting Invitation: ' . $meeting->title);

            $result = $message->send();
            
            if ($result) {
                Yii::info("Email sent successfully to: {$email}");
            } else {
                Yii::error("Email send() returned false for: {$email}");
            }
            
            return $result;
            
        } catch (\Exception $e) {
            Yii::error("Failed to send email to participant {$participant->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get email address from participant
     */
    private function getParticipantEmail($participant)
    {
        // Try different ways to get the email address
        if (!empty($participant->email)) {
            return $participant->email;
        }
        
        if ($participant->user && !empty($participant->user->email)) {
            return $participant->user->email;
        }
        
        // If you have a direct relation to user table
        if (isset($participant->user_id) && $participant->user) {
            return $participant->user->email;
        }
        
        return null;
    }

    /**
     * Send meeting update notifications
     */
    public function sendMeetingUpdates($meeting)
    {
        try {
            $participants = MeetingParticipants::find()
                ->where(['meeting_id' => $meeting->id])
                ->with('user')
                ->all();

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

    private function sendMeetingUpdate($meeting, $participant)
    {
        try {
            $email = $this->getParticipantEmail($participant);
            
            if (empty($email)) {
                return false;
            }

            return Yii::$app->mailer->compose('meeting_update', [
                    'meeting' => $meeting,
                    'participant' => $participant,
                ])
                ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name . ' System'])
                ->setTo($email)
                ->setSubject('Meeting Updated: ' . $meeting->title)
                ->send();
                
        } catch (\Exception $e) {
            Yii::error("Failed to send update email to {$email}: " . $e->getMessage());
            return false;
        }
    }
}