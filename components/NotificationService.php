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
     * Central: Create notification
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
            return true;
        } else {
            Yii::error("Failed to create notification: " . json_encode($notification->errors), __METHOD__);
            return false;
        }
    }

    /**
     * Get board or committee members
     */
    private static function getBoardOrCommitteeMembers($meeting)
    {
        if (!empty($meeting->committee_id)) {
            $members = Users::find()
                ->innerJoin('committee_members', 'committee_members.user_id = users.id')
                ->where([
                    'committee_members.committee_id' => $meeting->committee_id,
                    'committee_members.status' => 'active',
                    'users.status' => 10,
                ])
                ->all();

            if (!empty($members)) return $members;
        }

        if (!empty($meeting->board_id)) {
            $members = Users::find()
                ->innerJoin('board_members', 'board_members.user_id = users.id')
                ->where([
                    'board_members.board_id' => $meeting->board_id,
                    'board_members.status' => 'active',
                    'users.status' => 10,
                ])
                ->all();

            if (!empty($members)) return $members;
        }

        return Users::find()
            ->where(['company_id' => $meeting->company_id, 'status' => 10])
            ->all();
    }

    /**
     * Meeting notifications
     */
    public static function notifyMeetingCreated($meeting, $creatorId = null)
    {
        $creator = $creatorId ? Users::findOne($creatorId) : null;
        $creatorName = $creator
            ? ($creator->username ?? $creator->first_name . ' ' . $creator->last_name)
            : 'A user';

        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            $isCreator = ($user->id == $creatorId);

            $title = $isCreator ? 'Meeting Created Successfully' : 'New Meeting Scheduled';
            $message = $isCreator
                ? 'Your meeting "' . $meeting->title . '" has been scheduled for ' .
                    Yii::$app->formatter->asDatetime($meeting->meeting_date) .
                    '. All board members have been notified.'
                : 'A new meeting "' . $meeting->title . '" has been scheduled for ' .
                    Yii::$app->formatter->asDatetime($meeting->meeting_date) .
                    ' by ' . $creatorName . '.';

            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id,
                'committee_id' => $meeting->committee_id,
                'notification_type' => Notification::TYPE_MEETING_SCHEDULED,
                'title' => $title,
                'message' => $message,
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
        }
    }

    public static function notifyMeetingUpdated($meeting, $updaterId)
    {
        $updater = Users::findOne($updaterId);
        $updaterName = $updater
            ? ($updater->username ?? $updater->first_name . ' ' . $updater->last_name)
            : 'Someone';

        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            if ($user->id == $updaterId) continue;

            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id,
                'committee_id' => $meeting->committee_id,
                'notification_type' => Notification::TYPE_MEETING_UPDATED,
                'title' => 'Meeting Updated',
                'message' => $updaterName . ' has updated the meeting "' . $meeting->title . '".',
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
        }
    }

    public static function notifyMeetingCancelled($meeting, $cancelledBy)
    {
        $canceller = Users::findOne($cancelledBy);
        $cancellerName = $canceller
            ? ($canceller->username ?? $canceller->first_name . ' ' . $canceller->last_name)
            : 'Someone';

        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id,
                'committee_id' => $meeting->committee_id,
                'notification_type' => Notification::TYPE_MEETING_CANCELLED,
                'title' => 'Meeting Cancelled',
                'message' => 'The meeting "' . $meeting->title . '" has been cancelled by ' . $cancellerName . '.',
                'action_url' => '/meetings/index',
            ]);
        }
    }

    /**
     * Document notifications
     */
    public static function notifyDocumentCreated($document, $userId)
    {
        $notification = new Notification();
        $notification->user_id = $userId;
        $notification->message = "A new document '{$document->document_type}' has been uploaded.";
        $notification->document_id = $document->id;
        $notification->company_id = $document->company_id;
        $notification->save(false);
    }

    public static function notifyDocumentUpdated($document, $userId)
    {
        $notification = new Notification();
        $notification->user_id = $userId;
        $notification->message = "The document '{$document->document_type}' has been updated.";
        $notification->document_id = $document->id;
        $notification->company_id = $document->company_id;
        $notification->save(false);
    }

    /**
     * Papers notifications
     */
    public static function notifyPapersUpdated($meeting, $updaterId = null)
    {
        $updater = $updaterId ? Users::findOne($updaterId) : null;
        $updaterName = $updater
            ? ($updater->username ?? $updater->first_name . ' ' . $updater->last_name)
            : 'A user';

        $recipients = self::getBoardOrCommitteeMembers($meeting);

        foreach ($recipients as $user) {
            $isUpdater = ($user->id == $updaterId);

            $title = $isUpdater ? 'Papers Updated Successfully' : 'Board Papers Updated';
            $message = $isUpdater
                ? 'Your papers have been updated for the meeting "' . $meeting->title . '".'
                : 'Board papers have been updated for the meeting "' . $meeting->title . '" by ' . $updaterName . '.';

            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $meeting->company_id,
                'board_id' => $meeting->board_id,
                'committee_id' => $meeting->committee_id,
                'notification_type' => Notification::TYPE_PAPERS_UPDATED,
                'title' => $title,
                'message' => $message,
                'action_url' => '/meetings/view?id=' . $meeting->id,
            ]);
        }
    }

    /**
     * Standalone Document Uploaded
     */
    public static function notifyStandaloneDocumentUploaded($document, $uploaderId = null, $action = 'created')
    {
        $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
        $uploaderName = $uploader
            ? ($uploader->username ?? $uploader->first_name . ' ' . $uploader->last_name)
            : 'A user';

        $recipients = Users::find()
            ->where(['company_id' => $document->company_id, 'status' => 10])
            ->all();

        foreach ($recipients as $user) {
            $isUploader = ($user->id == $uploaderId);

            if ($action === 'created') {
                $title = $isUploader ? 'Document Uploaded Successfully' : 'New Document Available';
                $message = $isUploader
                    ? 'Your document "' . $document->file_name . '" has been uploaded successfully.'
                    : $uploaderName . ' uploaded a new document "' . $document->file_name . '".';
                $type = Notification::TYPE_PAPERS_UPLOADED;
            } else {
                $title = $isUploader ? 'Document Updated Successfully' : 'Document Updated';
                $message = $isUploader
                    ? 'Your document "' . $document->file_name . '" has been updated successfully.'
                    : $uploaderName . ' updated the document "' . $document->file_name . '".';
                $type = Notification::TYPE_PAPERS_UPDATED;
            }

            self::createNotification([
                'user_id' => $user->id,
                'company_id' => $document->company_id,
                'notification_type' => $type,
                'title' => $title,
                'message' => $message,
                'action_url' => '/documents/view?id=' . $document->id,
            ]);
        }
    }

    /**
     * Get count of unread notifications for a user
     */
    public static function getUnreadCount($userId)
    {
        return Notification::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->count();
    }

    /**
     * Get recent notifications for a user
     */
    public static function getRecentNotifications($userId, $limit = 10)
    {
        return Notification::find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Notify specific users
     */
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
