<?php

namespace app\components;

use Yii;
use yii\db\Expression;
use app\models\{
    Users,
    Notification,
    Meetings
};

class NotificationService
{
    /**
     * Helper method to create and save notification with error handling
     * 
     * @param array $data
     * @return bool
     */
    private static function createNotification($data)
    {
        try {
            $notification = new Notification();
            $notification->user_id = $data['user_id'];
            $notification->type = $data['type'];
            $notification->title = $data['title'];
            $notification->message = $data['message'];
            $notification->link = $data['link'] ?? null;
            $notification->related_id = $data['related_id'] ?? null;
            $notification->company_id = $data['company_id'] ?? null;
            $notification->created_by = $data['created_by'] ?? null;
            $notification->is_read = false;

            if (!$notification->save()) {
                Yii::error("Failed to save notification: " . json_encode($notification->errors), __METHOD__);
                return false;
            }
            return true;
        } catch (\Exception $e) {
            Yii::error("Exception in createNotification: " . $e->getMessage(), __METHOD__);
            return false;
        }
    }

    /**
     * Helper: Check if user is active (handles both integer and string status)
     * 
     * @param Users|null $user
     * @return bool
     */
    private static function isUserActive($user)
    {
        if (!$user) return false;
        
        $status = $user->status;
        return $status === 10 || 
               $status === '10' || 
               $status === 'active' || 
               $status === 'Active';
    }

    /**
     * Helper: Get user's full name with fallback
     */
    private static function getUserName($user)
    {
        if (!$user) return 'A user';
        
        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        if (!empty($fullName)) {
            return $fullName;
        }
        
        return $user->username ?? 'A user';
    }

    /**
     * ✅ Meeting Created - Send to ELIGIBLE users only
     * 
     * @param Meetings $meeting
     * @param int|null $creatorId
     * @return int Number of notifications sent
     */
    public static function notifyMeetingCreated($meeting, $creatorId = null)
    {
        try {
            Yii::info("=== notifyMeetingCreated STARTED ===", __METHOD__);
            Yii::info("Meeting ID: {$meeting->id}, Company ID: {$meeting->company_id}, Creator: {$creatorId}", __METHOD__);
            
            $creator = $creatorId ? Users::findOne($creatorId) : null;
            $creatorName = self::getUserName($creator);

            // ✅ USE ELIGIBLE USERS METHOD FROM MEETING MODEL
            $eligibleUsers = $meeting->getEligibleUsers();

            if (empty($eligibleUsers)) {
                Yii::warning("No eligible users found for meeting #{$meeting->id}", __METHOD__);
                return 0;
            }

            Yii::info("Found " . count($eligibleUsers) . " eligible users to notify", __METHOD__);

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                // Check if user is active
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isCreator = ($user->id == $creatorId);
                
                $notificationData = [
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_MEETING,
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $creatorId,
                ];

                if ($isCreator) {
                    $notificationData['title'] = '✓ Meeting Created Successfully';
                    $notificationData['message'] = sprintf(
                        'Your meeting "%s" has been scheduled for %s. All eligible members have been notified.',
                        $meeting->title,
                        Yii::$app->formatter->asDatetime($meeting->start_time)
                    );
                } else {
                    $notificationData['title'] = 'New Meeting Scheduled';
                    $notificationData['message'] = sprintf(
                        'A new meeting "%s" has been scheduled for %s by %s.',
                        $meeting->title,
                        Yii::$app->formatter->asDatetime($meeting->start_time),
                        $creatorName
                    );
                }

                if (self::createNotification($notificationData)) {
                    $successCount++;
                }
            }

            Yii::info("Successfully created {$successCount} notifications for meeting #{$meeting->id}", __METHOD__);
            
            // Send emails to eligible users using Mailer component
            self::sendMeetingEmailToEligible($eligibleUsers, $meeting, $creatorId, 'created');
            
            return $successCount;

        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingCreated: " . $e->getMessage(), __METHOD__);
            Yii::error("Stack trace: " . $e->getTraceAsString(), __METHOD__);
            return 0;
        }
    }

    /**
     * 🔔 Meeting Updated - Send to ELIGIBLE users only
     * 
     * @param Meetings $meeting
     * @param int $updatedBy
     * @return int
     */
    public static function notifyMeetingUpdated(Meetings $meeting, $updatedBy)
    {
        try {
            $updater = Users::findOne($updatedBy);
            $updaterName = self::getUserName($updater);

            // ✅ USE ELIGIBLE USERS METHOD
            $eligibleUsers = $meeting->getEligibleUsers();

            if (empty($eligibleUsers)) {
                Yii::warning("No eligible users found for meeting #{$meeting->id}", __METHOD__);
                return 0;
            }

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                // Skip the person who made the update
                if ($user->id == $updatedBy) {
                    continue;
                }

                if (!self::isUserActive($user)) {
                    continue;
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_MEETING,
                    'title' => 'Meeting Updated',
                    'message' => sprintf(
                        '%s has updated the meeting "%s".',
                        $updaterName,
                        $meeting->title
                    ),
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $updatedBy,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} update notifications for meeting #{$meeting->id}", __METHOD__);
            
            // Send emails (exclude updater)
            $emailUsers = array_filter($eligibleUsers, fn($u) => $u->id != $updatedBy);
            self::sendMeetingEmailToEligible($emailUsers, $meeting, $updatedBy, 'updated');
            
            return $successCount;

        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingUpdated: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * ❌ Meeting Cancelled - Send to ELIGIBLE users only
     * 
     * @param Meetings $meeting
     * @param int $cancelledBy
     * @return int
     */
    public static function notifyMeetingCancelled($meeting, $cancelledBy)
    {
        try {
            $canceller = Users::findOne($cancelledBy);
            $cancellerName = self::getUserName($canceller);

            // ✅ USE ELIGIBLE USERS METHOD
            $eligibleUsers = $meeting->getEligibleUsers();

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if ($user->id == $cancelledBy) continue;

                if (!self::isUserActive($user)) {
                    continue;
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_MEETING,
                    'title' => 'Meeting Cancelled',
                    'message' => sprintf(
                        '%s has cancelled the meeting "%s" scheduled for %s.',
                        $cancellerName,
                        $meeting->title,
                        Yii::$app->formatter->asDatetime($meeting->start_time)
                    ),
                    'link' => null,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $cancelledBy,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} cancellation notifications for meeting #{$meeting->id}", __METHOD__);
            
            // Send emails (exclude canceller)
            $emailUsers = array_filter($eligibleUsers, fn($u) => $u->id != $cancelledBy);
            self::sendMeetingEmailToEligible($emailUsers, $meeting, $cancelledBy, 'cancelled');
            
            return $successCount;

        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingCancelled: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * 📧 Meeting Invitations Sent
     * 
     * @param Meetings $meeting
     * @param int $sentBy
     * @return int
     */
    public static function notifyMeetingInvitationsSent($meeting, $sentBy)
    {
        try {
            // ✅ USE ELIGIBLE USERS METHOD
            $eligibleUsers = $meeting->getEligibleUsers();

            if (empty($eligibleUsers)) {
                Yii::warning("No eligible users to notify for meeting #{$meeting->id}", __METHOD__);
                return 0;
            }

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_MEETING,
                    'title' => 'Meeting Invitation',
                    'message' => sprintf(
                        'You have been invited to the meeting "%s" scheduled for %s.',
                        $meeting->title,
                        Yii::$app->formatter->asDatetime($meeting->start_time)
                    ),
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $sentBy,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} invitation notifications for meeting #{$meeting->id}", __METHOD__);
            
            // Send emails
            self::sendMeetingEmailToEligible($eligibleUsers, $meeting, $sentBy, 'invitation');
            
            return $successCount;

        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingInvitationsSent: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * 📄 Document Created/Uploaded
     * 
     * @param object $document
     * @param Meetings|null $meeting
     * @param int|null $uploaderId
     * @return int
     */
    public static function notifyDocumentCreated($document, $meeting = null, $uploaderId = null)
    {
        return self::notifyDocumentUploaded($document, $meeting, $uploaderId);
    }

    public static function notifyDocumentUploaded($document, $meeting = null, $uploaderId = null)
    {
        try {
            $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
            $uploaderName = self::getUserName($uploader);

            // If document is related to a meeting, notify only eligible meeting users
            if ($meeting) {
                $eligibleUsers = $meeting->getEligibleUsers();
            } else {
                // Otherwise, notify all active company users
                $eligibleUsers = Users::find()
                    ->where(['company_id' => $document->company_id])
                    ->andWhere(['status' => 'active'])
                    ->all();
            }

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isUploader = ($user->id == $uploaderId);
                
                $message = $uploaderName . ' uploaded "' . $document->file_name . '"';
                if ($meeting) {
                    $message .= ' for the meeting "' . $meeting->title . '"';
                }

                if ($isUploader) {
                    $title = '✓ Document Uploaded Successfully';
                    $message = 'Your document "' . $document->file_name . '" has been uploaded';
                    if ($meeting) {
                        $message .= ' for the meeting "' . $meeting->title . '"';
                    }
                    $message .= '.';
                } else {
                    $title = 'New Document Available';
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_DOCUMENT,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/documents/view?id=' . $document->id,
                    'related_id' => $document->id,
                    'company_id' => $document->company_id,
                    'created_by' => $uploaderId,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} document upload notifications", __METHOD__);
            
            // Send emails via notificationMailer component
            $emailUsers = array_filter($eligibleUsers, fn($u) => $u->id != $uploaderId);
            if (!empty($emailUsers)) {
                try {
                    Yii::$app->notificationMailer->sendDocumentUpdatedNotification($document, $meeting, $uploader);
                } catch (\Exception $e) {
                    Yii::error("Failed to send document emails: " . $e->getMessage(), __METHOD__);
                }
            }
            
            return $successCount;

        } catch (\Exception $e) {
            Yii::error("Error in notifyDocumentUploaded: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * 📑 Document Updated
     * 
     * @param object $document
     * @param Meetings|null $meeting
     * @param int|null $updaterId
     * @return int
     */
    public static function notifyDocumentUpdated($document, $meeting = null, $updaterId = null)
    {
        try {
            $updater = $updaterId ? Users::findOne($updaterId) : null;
            $updaterName = self::getUserName($updater);

            // If document is related to a meeting, notify only eligible meeting users
            if ($meeting) {
                $eligibleUsers = $meeting->getEligibleUsers();
            } else {
                $eligibleUsers = Users::find()
                    ->where(['company_id' => $document->company_id])
                    ->andWhere(['status' => 'active'])
                    ->all();
            }

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isUpdater = ($user->id == $updaterId);

                $message = $updaterName . ' updated "' . $document->file_name . '"';

                if ($isUpdater) {
                    $title = '✓ Document Updated Successfully';
                    $message = 'Your changes to "' . $document->file_name . '" have been saved.';
                } else {
                    $title = 'Document Updated';
                }

                if ($meeting) {
                    $message .= ' for the meeting "' . $meeting->title . '"';
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_DOCUMENT,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/documents/view?id=' . $document->id,
                    'related_id' => $document->id,
                    'company_id' => $document->company_id,
                    'created_by' => $updaterId,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} document update notifications", __METHOD__);
            
            // Send emails (exclude updater)
            $emailUsers = array_filter($eligibleUsers, fn($u) => $u->id != $updaterId);
            if (!empty($emailUsers)) {
                try {
                    Yii::$app->notificationMailer->sendDocumentUpdatedNotification($document, $meeting, $updater);
                } catch (\Exception $e) {
                    Yii::error("Failed to send document update emails: " . $e->getMessage(), __METHOD__);
                }
            }
            
            return $successCount;

        } catch (\Exception $e) {
            Yii::error("Error in notifyDocumentUpdated: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * 📧 Send email to eligible users for meeting notifications
     * Uses the meeting-notification.php email template
     * 
     * @param array $users
     * @param Meetings $meeting
     * @param int|null $triggeredBy
     * @param string $action (created|updated|cancelled|invitation)
     * @return void
     */
    private static function sendMeetingEmailToEligible($users, $meeting, $triggeredBy, $action)
    {
        if (empty($users)) {
            return;
        }

        try {
            $subject = match($action) {
                'created' => "New Meeting: {$meeting->title}",
                'updated' => "Meeting Updated: {$meeting->title}",
                'cancelled' => "Meeting Cancelled: {$meeting->title}",
                'invitation' => "Meeting Invitation: {$meeting->title}",
                default => "Meeting Notification: {$meeting->title}",
            };

            foreach ($users as $user) {
                if (empty($user->email)) {
                    continue;
                }

                try {
                    // Use the email template from views/email/meeting-notification.php
                    Yii::$app->mailer->compose('@app/views/email/meeting-notification', [
                        'user' => $user,
                        'meeting' => $meeting,
                        'action' => $action,
                    ])
                    ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                    ->setTo($user->email)
                    ->setSubject($subject)
                    ->send();
                    
                } catch (\Exception $e) {
                    Yii::error("Failed to send email to {$user->email}: " . $e->getMessage(), __METHOD__);
                }
            }
        } catch (\Exception $e) {
            Yii::error("Error in sendMeetingEmailToEligible: " . $e->getMessage(), __METHOD__);
        }
    }

    // ============== BOARD PAPERS NOTIFICATIONS ==============

    /**
     * 📑 Board Papers Uploaded
     * 
     * @param Meetings $meeting
     * @param int|null $uploaderId
     * @return int
     */
    public static function notifyPapersUploaded($meeting, $uploaderId = null)
    {
        try {
            $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
            $uploaderName = self::getUserName($uploader);

            $eligibleUsers = $meeting->getEligibleUsers();

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isUploader = ($user->id == $uploaderId);
                
                if ($isUploader) {
                    $title = '✓ Board Papers Uploaded Successfully';
                    $message = 'Your board papers for meeting "' . $meeting->title . '" have been uploaded.';
                } else {
                    $title = 'New Board Papers Available';
                    $message = $uploaderName . ' uploaded board papers for meeting "' . $meeting->title . '".';
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_DOCUMENT,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $uploaderId,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} board papers upload notifications", __METHOD__);
            return $successCount;
            
        } catch (\Exception $e) {
            Yii::error("Error in notifyPapersUploaded: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * 📑 Board Papers Updated
     * 
     * @param Meetings $meeting
     * @param int|null $updaterId
     * @return int
     */
    public static function notifyPapersUpdated($meeting, $updaterId = null)
    {
        try {
            $updater = $updaterId ? Users::findOne($updaterId) : null;
            $updaterName = self::getUserName($updater);

            $eligibleUsers = $meeting->getEligibleUsers();

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isUpdater = ($user->id == $updaterId);
                
                if ($isUpdater) {
                    $title = '✓ Board Papers Updated Successfully';
                    $message = 'Your changes to board papers for meeting "' . $meeting->title . '" have been saved.';
                } else {
                    $title = 'Board Papers Updated';
                    $message = $updaterName . ' updated board papers for meeting "' . $meeting->title . '".';
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_DOCUMENT,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $updaterId,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} board papers update notifications", __METHOD__);
            return $successCount;
            
        } catch (\Exception $e) {
            Yii::error("Error in notifyPapersUpdated: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    // ============== RESOLUTION & AGENDA NOTIFICATIONS ==============

    /**
     * ⚖️ Resolution Submitted
     * 
     * @param object $resolution
     * @param int|null $creatorId
     * @return int
     */
    public static function notifyResolutionPending($resolution, $creatorId = null)
    {
        try {
            $creator = $creatorId ? Users::findOne($creatorId) : null;
            $creatorName = self::getUserName($creator);

            $companyUsers = Users::find()
                ->where(['company_id' => $resolution->company_id])
                ->andWhere(['status' => 'active'])
                ->all();

            $successCount = 0;
            foreach ($companyUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isCreator = ($user->id == $creatorId);
                
                if ($isCreator) {
                    $title = '✓ Resolution Submitted';
                    $message = 'Your resolution "' . $resolution->title . '" has been submitted and is pending review.';
                } else {
                    $title = 'Action Required: New Resolution';
                    $message = $creatorName . ' submitted resolution "' . $resolution->title . '" for your review.';
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_RESOLUTION,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/resolutions/view?id=' . $resolution->id,
                    'related_id' => $resolution->id,
                    'company_id' => $resolution->company_id,
                    'created_by' => $creatorId,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} resolution notifications", __METHOD__);
            return $successCount;
            
        } catch (\Exception $e) {
            Yii::error("Error in notifyResolutionPending: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    /**
     * 📋 Agenda Item Created
     * 
     * @param object $agenda
     * @param Meetings $meeting
     * @param int|null $creatorId
     * @return int
     */
    public static function notifyAgendaCreated($agenda, $meeting, $creatorId = null)
    {
        try {
            $creator = $creatorId ? Users::findOne($creatorId) : null;
            $creatorName = self::getUserName($creator);

            $eligibleUsers = $meeting->getEligibleUsers();

            $successCount = 0;
            foreach ($eligibleUsers as $user) {
                if (!self::isUserActive($user)) {
                    continue;
                }

                $isCreator = ($user->id == $creatorId);
                
                if ($isCreator) {
                    $title = '✓ Agenda Item Added';
                    $message = 'Your agenda item "' . $agenda->title . '" has been added to "' . $meeting->title . '".';
                } else {
                    $title = 'New Agenda Item';
                    $message = $creatorName . ' added agenda item "' . $agenda->title . '" to "' . $meeting->title . '".';
                }

                if (self::createNotification([
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_AGENDA,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $agenda->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $creatorId,
                ])) {
                    $successCount++;
                }
            }

            Yii::info("Sent {$successCount} agenda notifications", __METHOD__);
            return $successCount;
            
        } catch (\Exception $e) {
            Yii::error("Error in notifyAgendaCreated: " . $e->getMessage(), __METHOD__);
            return 0;
        }
    }

    // ============== UTILITY METHODS ==============

    /**
     * Get unread count for a user
     * 
     * @param int $userId
     * @return int
     */
    public static function getUnreadCount($userId)
    {
        return Notification::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->count();
    }

    /**
     * Get recent notifications for a user
     * 
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public static function getRecentNotifications($userId, $limit = 5)
    {
        return Notification::find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Mark all notifications as read for a user
     * 
     * @param int $userId
     * @return int
     */
    public static function markAllAsRead($userId)
    {
        return Notification::updateAll(
            ['is_read' => true, 'read_at' => new Expression('NOW()')],
            ['user_id' => $userId, 'is_read' => false]
        );
    }

    /**
     * Delete old read notifications
     * 
     * @param int $days
     * @return int
     */
    public static function deleteOldNotifications($days = 30)
    {
        return Notification::deleteAll([
            'and',
            ['is_read' => true],
            ['<', 'created_at', new Expression("NOW() - INTERVAL '{$days} days'")]
        ]);
    }

    /**
     * Notify specific users
     * 
     * @param array $userIds
     * @param string $type
     * @param string $title
     * @param string $message
     * @param string|null $link
     * @param int|null $relatedId
     * @param int|null $companyId
     * @param int|null $createdBy
     * @return int
     */
    public static function notifySpecificUsers($userIds, $type, $title, $message, $link = null, $relatedId = null, $companyId = null, $createdBy = null)
    {
        $successCount = 0;
        foreach ($userIds as $userId) {
            $user = Users::findOne($userId);
            if ($user && self::isUserActive($user)) {
                if (self::createNotification([
                    'user_id' => $userId,
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'link' => $link,
                    'related_id' => $relatedId,
                    'company_id' => $companyId,
                    'created_by' => $createdBy,
                ])) {
                    $successCount++;
                }
            }
        }
        return $successCount;
    }
}