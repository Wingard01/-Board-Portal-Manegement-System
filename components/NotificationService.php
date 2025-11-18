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
     * Create notification - Central function
     */
    private static function createNotification($params)
    {
        $notification = new Notification();
        $notification->user_id = $params['user_id'];
        $notification->company_id = $params['company_id'] ?? null;
        $notification->board_id = $params['board_id'] ?? null;
        $notification->committee_id = $params['committee_id'] ?? null;
        $notification->notification_type = $params['notification_type'];
        $notification->title = $params['title'];
        $notification->message = $params['message'];
        $notification->action_url = $params['action_url'] ?? null;
        $notification->is_read = false;
        $notification->email_sent = false;
        
        if ($notification->save()) {
            Yii::info("Notification created for user {$params['user_id']}", __METHOD__);
            
            // TODO: Send email immediately here
            // self::sendEmailNotification($notification);
            
            return true;
        } else {
            Yii::error("Failed to create notification: " . json_encode($notification->errors), __METHOD__);
            return false;
        }
    }

    /**
     * Get board/committee members to notify
     */
    private static function getBoardOrCommitteeMembers($meeting)
    {
        // Priority 1: Committee members (if meeting is for a committee)
        if (!empty($meeting->committee_id)) {
            Yii::info("Getting committee members for committee_id={$meeting->committee_id}", __METHOD__);
            
            // Adjust this query based on your actual committee_members table structure
            $members = Users::find()
                ->innerJoin('committee_members', 'committee_members.user_id = users.id')
                ->where(['committee_members.committee_id' => $meeting->committee_id])
                ->andWhere(['committee_members.status' => 'active'])
                ->andWhere(['users.status' => 10])
                ->all();
            
            if (!empty($members)) {
                Yii::info("Found " . count($members) . " committee members", __METHOD__);
                return $members;
            }
        }
        
        // Priority 2: Board members (if meeting is for a board)
        if (!empty($meeting->board_id)) {
            Yii::info("Getting board members for board_id={$meeting->board_id}", __METHOD__);
            
            // Adjust this query based on your actual board_members table structure
            $members = Users::find()
                ->innerJoin('board_members', 'board_members.user_id = users.id')
                ->where(['board_members.board_id' => $meeting->board_id])
                ->andWhere(['board_members.status' => 'active'])
                ->andWhere(['users.status' => 10])
                ->all();
            
            if (!empty($members)) {
                Yii::info("Found " . count($members) . " board members", __METHOD__);
                return $members;
            }
        }
        
        // Priority 3: All company users (fallback)
        Yii::info("Falling back to all company users for company_id={$meeting->company_id}", __METHOD__);
        
        return Users::find()
            ->where(['company_id' => $meeting->company_id])
            ->andWhere(['status' => 10])
            ->all();
    }

    /**
     * Meeting Created - MAIN NOTIFICATION FUNCTION
     */
    public static function notifyMeetingCreated($meeting, $creatorId = null)
    {
        Yii::info("=== Starting notifyMeetingCreated for meeting {$meeting->id} ===", __METHOD__);
        
        $creator = $creatorId ? Users::findOne($creatorId) : null;
        $creatorName = $creator ? ($creator->username ?? $creator->first_name . ' ' . $creator->last_name) : 'A user';
        
        // Get recipients based on board/committee or company
        $recipients = self::getBoardOrCommitteeMembers($meeting);
        
        if (empty($recipients)) {
            Yii::warning("No recipients found for meeting {$meeting->id}", __METHOD__);
            return;
        }

        Yii::info("Found " . count($recipients) . " recipients to notify", __METHOD__);

        // Send notifications to each recipient
        foreach ($recipients as $user) {
            $isCreator = ($user->id == $creatorId);
            
            // Creator gets special message
            if ($isCreator) {
                $title = 'Meeting Created Successfully';
                $message = 'Your meeting "' . $meeting->title . '" has been scheduled for ' . 
                          Yii::$app->formatter->asDatetime($meeting->meeting_date) . 
                          '. All board members have been notified.';
            } else {
                // Other members get regular message
                $title = 'New Meeting Scheduled';
                $message = 'A new meeting "' . $meeting->title . '" has been scheduled for ' . 
                          Yii::$app->formatter->asDatetime($meeting->meeting_date) . 
                          ' by ' . $creatorName . '.';
            }
            
            $result = self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id ?? null,
                'committee_id' => $meeting->committee_id ?? null,
                'notification_type' => Notification::TYPE_MEETING_SCHEDULED,
                'title' => $title,
                'message' => $message,
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
            
            if (!$result) {
                Yii::error("Failed to create notification for user {$user->id}", __METHOD__);
            }
        }
        
        Yii::info("=== Completed notifyMeetingCreated for meeting {$meeting->id} ===", __METHOD__);
    }

    /**
     * Meeting Updated
     */
    public static function notifyMeetingUpdated($meeting, $updaterId)
    {
        Yii::info("=== Starting notifyMeetingUpdated for meeting {$meeting->id} ===", __METHOD__);
        
        $updater = Users::findOne($updaterId);
        $updaterName = $updater ? ($updater->username ?? $updater->first_name . ' ' . $updater->last_name) : 'Someone';
        
        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            // Don't notify the person who updated
            if ($user->id == $updaterId) continue;
            
            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id ?? null,
                'committee_id' => $meeting->committee_id ?? null,
                'notification_type' => Notification::TYPE_MEETING_UPDATED,
                'title' => 'Meeting Updated',
                'message' => $updaterName . ' has updated the meeting "' . $meeting->title . '".',
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
        }
        
        Yii::info("=== Completed notifyMeetingUpdated for meeting {$meeting->id} ===", __METHOD__);
    }

    /**
     * Meeting Cancelled
     */
    public static function notifyMeetingCancelled($meeting, $cancelledBy)
    {
        Yii::info("=== Starting notifyMeetingCancelled for meeting {$meeting->id} ===", __METHOD__);
        
        $canceller = Users::findOne($cancelledBy);
        $cancellerName = $canceller ? ($canceller->username ?? $canceller->first_name . ' ' . $canceller->last_name) : 'Someone';
        
        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id ?? null,
                'committee_id' => $meeting->committee_id ?? null,
                'notification_type' => Notification::TYPE_MEETING_CANCELLED,
                'title' => 'Meeting Cancelled',
                'message' => 'The meeting "' . $meeting->title . '" has been cancelled by ' . $cancellerName . '.',
                'action_url' => '/meetings/index',
            ]);
        }
        
        Yii::info("=== Completed notifyMeetingCancelled for meeting {$meeting->id} ===", __METHOD__);
    }

    /**
     * Meeting Invitations Sent (Email only notification)
     */
    public static function notifyMeetingInvitationsSent($meeting, $sentBy)
    {
        // Notify only the person who sent invitations
        self::createNotification([
            'user_id' => $sentBy,
            'company_id' => $meeting->company_id,
            'board_id' => $meeting->board_id ?? null,
            'committee_id' => $meeting->committee_id ?? null,
            'notification_type' => Notification::TYPE_MEETING_SCHEDULED,
            'title' => 'Invitations Sent Successfully',
            'message' => 'Email invitations have been sent to all participants for the meeting "' . $meeting->title . '".',
            'action_url' => '/meetings/view?id=' . $meeting->id,
        ]);
    }

    /**
     * Board Papers Uploaded
     */
    public static function notifyPapersUploaded($meeting, $uploaderId = null)
    {
        Yii::info("=== Starting notifyPapersUploaded for meeting {$meeting->id} ===", __METHOD__);
        
        $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
        $uploaderName = $uploader ? ($uploader->username ?? $uploader->first_name . ' ' . $uploader->last_name) : 'A user';
        
        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            $isUploader = ($user->id == $uploaderId);
            
            if ($isUploader) {
                $title = 'Papers Uploaded Successfully';
                $message = 'Your papers have been uploaded for the meeting "' . $meeting->title . '".';
            } else {
                $title = 'Board Papers Available';
                $message = 'Board papers have been uploaded for the meeting "' . $meeting->title . '" by ' . $uploaderName . '.';
            }
            
            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id ?? null,
                'committee_id' => $meeting->committee_id ?? null,
                'notification_type' => Notification::TYPE_PAPERS_UPLOADED,
                'title' => $title,
                'message' => $message,
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
        }
        
        Yii::info("=== Completed notifyPapersUploaded for meeting {$meeting->id} ===", __METHOD__);
    }

    /**
     * Minutes Published
     */
    public static function notifyMinutesPublished($meeting, $publisherId = null)
    {
        Yii::info("=== Starting notifyMinutesPublished for meeting {$meeting->id} ===", __METHOD__);
        
        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id ?? null,
                'committee_id' => $meeting->committee_id ?? null,
                'notification_type' => Notification::TYPE_MINUTES_PUBLISHED,
                'title' => 'Meeting Minutes Available',
                'message' => 'Minutes for the meeting "' . $meeting->title . '" are now available.',
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
        }
        
        Yii::info("=== Completed notifyMinutesPublished for meeting {$meeting->id} ===", __METHOD__);
    }

    /**
     * Action Assigned
     */
    public static function notifyActionAssigned($action, $assignerId = null)
    {
        self::createNotification([
            'user_id' => $action->assigned_to,
            'company_id' => $action->company_id ?? null,
            'board_id' => $action->board_id ?? null,
            'committee_id' => $action->committee_id ?? null,
            'notification_type' => Notification::TYPE_ACTION_ASSIGNED,
            'title' => 'Action Assigned to You',
            'message' => 'You have been assigned an action: "' . $action->title . '". Due date: ' . 
                         Yii::$app->formatter->asDate($action->due_date) . '.',
            'action_url' => '/actions/view?id=' . $action->id,
        ]);
    }

    /**
     * Resolution Passed
     */
    public static function notifyResolutionPassed($resolution, $creatorId = null)
    {
        $creator = $creatorId ? Users::findOne($creatorId) : null;
        $creatorName = $creator ? ($creator->username ?? $creator->first_name . ' ' . $creator->last_name) : 'A user';
        
        $users = Users::find()
            ->where(['company_id' => $resolution->company_id])
            ->andWhere(['status' => 10])
            ->all();

        foreach ($users as $user) {
            $isCreator = ($user->id == $creatorId);
            
            if ($isCreator) {
                $title = 'Resolution Submitted';
                $message = 'Your resolution "' . $resolution->title . '" has been submitted and is pending review.';
            } else {
                $title = 'New Resolution Passed';
                $message = $creatorName . ' submitted resolution "' . $resolution->title . '" for your review.';
            }
            
            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $resolution->company_id,
                'board_id' => $resolution->board_id ?? null,
                'committee_id' => $resolution->committee_id ?? null,
                'notification_type' => Notification::TYPE_RESOLUTION_PASSED,
                'title' => $title,
                'message' => $message,
                'action_url' => '/resolutions/view?id=' . $resolution->id,
            ]);
        }
    }

    // ========== LEGACY SUPPORT METHODS ==========
    
    public static function notifyDocumentUploaded($document, $meeting = null, $uploaderId = null)
    {
        if ($meeting) {
            self::notifyPapersUploaded($meeting, $uploaderId);
        }
    }

    public static function notifyDocumentUpdated($document, $meeting = null, $updaterId = null)
    {
        // Legacy support - can be implemented later
    }

    public static function notifyAgendaCreated($agenda, $meeting, $creatorId = null)
    {
        // Legacy support - can be implemented later
    }

    public static function notifyResolutionPending($resolution, $creatorId = null)
    {
        self::notifyResolutionPassed($resolution, $creatorId);
    }

    // ========== UTILITY METHODS ==========
    
    public static function getUnreadCount($userId)
    {
        return Notification::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->count();
    }

    public static function getRecentNotifications($userId, $limit = 10)
    {
        return Notification::find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    public static function markAllAsRead($userId)
    {
        return Notification::updateAll(
            ['is_read' => true, 'read_at' => new Expression('NOW()')],
            ['user_id' => $userId, 'is_read' => false]
        );
    }

    public static function deleteOldNotifications($days = 30)
    {
        $date = new Expression("NOW() - INTERVAL '$days days'");
        return Notification::deleteAll([
            'and',
            ['is_read' => true],
            ['<', 'created_at', $date],
        ]);
    }
     
    /**
 * Board Papers Updated (for meeting documents)
 */
public static function notifyPapersUpdated($meeting, $updaterId = null)
{
    Yii::info("=== Starting notifyPapersUpdated for meeting {$meeting->id} ===", __METHOD__);
    
    $updater = $updaterId ? Users::findOne($updaterId) : null;
    $updaterName = $updater ? ($updater->username ?? $updater->first_name . ' ' . $updater->last_name) : 'A user';
    
    $recipients = self::getBoardOrCommitteeMembers($meeting);

    foreach ($recipients as $user) {
        $isUpdater = ($user->id == $updaterId);
        
        if ($isUpdater) {
            $title = 'Papers Updated Successfully';
            $message = 'Your papers have been updated for the meeting "' . $meeting->title . '".';
        } else {
            $title = 'Board Papers Updated';
            $message = 'Board papers have been updated for the meeting "' . $meeting->title . '" by ' . $updaterName . '.';
        }
        
        self::createNotification([
            'user_id' => $user->id,
            'company_id' => $meeting->company_id,
            'board_id' => $meeting->board_id ?? null,
            'committee_id' => $meeting->committee_id ?? null,
            'notification_type' => Notification::TYPE_PAPERS_UPDATED,
            'title' => $title,
            'message' => $message,
            'action_url' => '/meetings/view?id=' . $meeting->id,
        ]);
    }
    
    Yii::info("=== Completed notifyPapersUpdated for meeting {$meeting->id} ===", __METHOD__);
}

/**
 * Standalone Document Uploaded (not related to meeting)
 */
public static function notifyStandaloneDocumentUploaded($document, $uploaderId = null, $action = 'created')
{
    Yii::info("=== Starting notifyStandaloneDocumentUploaded for document {$document->id} ===", __METHOD__);
    
    $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
    $uploaderName = $uploader ? ($uploader->username ?? $uploader->first_name . ' ' . $uploader->last_name) : 'A user';
    
    // Get all company users
    $recipients = Users::find()
        ->where(['company_id' => $document->company_id])
        ->andWhere(['status' => 10])
        ->all();
    
    if (empty($recipients)) {
        Yii::warning("No recipients found for document {$document->id}", __METHOD__);
        return;
    }

    foreach ($recipients as $user) {
        $isUploader = ($user->id == $uploaderId);
        
        if ($action === 'created') {
            if ($isUploader) {
                $title = 'Document Uploaded Successfully';
                $message = 'Your document "' . $document->file_name . '" has been uploaded successfully.';
            } else {
                $title = 'New Document Available';
                $message = $uploaderName . ' uploaded a new document "' . $document->file_name . '".';
            }
            $notificationType = Notification::TYPE_PAPERS_UPLOADED;
        } else {
            if ($isUploader) {
                $title = 'Document Updated Successfully';
                $message = 'Your document "' . $document->file_name . '" has been updated successfully.';
            } else {
                $title = 'Document Updated';
                $message = $uploaderName . ' updated the document "' . $document->file_name . '".';
            }
            $notificationType = Notification::TYPE_PAPERS_UPDATED;
        }
        
        self::createNotification([
            'user_id' => $user->id,
            'company_id' => $document->company_id,
            'board_id' => null,
            'committee_id' => null,
            'notification_type' => $notificationType,
            'title' => $title,
            'message' => $message,
            'action_url' => '/documents/view?id=' . $document->id,
        ]);
    }
    
    Yii::info("=== Completed notifyStandaloneDocumentUploaded for document {$document->id} ===", __METHOD__);
}

    public static function notifySpecificUsers($userIds, $notificationType, $title, $message, $actionUrl = null, $companyId = null, $boardId = null, $committeeId = null)
    {
        foreach ($userIds as $userId) {
            self::createNotification([
                'user_id' => $userId,
                'company_id' => $companyId,
                'board_id' => $boardId,
                'committee_id' => $committeeId,
                'notification_type' => $notificationType,
                'title' => $title,
                'message' => $message,
                'action_url' => $actionUrl,
            ]);
        }
    }
}