<?php
namespace app\components;

use Yii;
use yii\db\Expression;
use app\models\{
    Users,
    Notification,
    Notifications,
    Meetings
};

class NotificationService
{
    /**
     * 🔔 Send in-app notification when a meeting is updated
     */
    public static function notifyMeetingUpdated(Meetings $meeting, $updatedBy)
    {
        $updater = Users::findOne($updatedBy);
        $participants = $meeting->participants ?? [];

        foreach ($participants as $participant) {
            if ($participant->user_id == $updatedBy) {
                continue;
            }

            $notification = new Notification();
            $notification->user_id = $participant->user_id;
            $notification->type = Notification::TYPE_MEETING;
            $notification->title = 'Meeting Updated';
            $notification->message = sprintf(
                '%s has updated the meeting "%s".',
                $updater ? $updater->username : 'Someone',
                $meeting->title
            );
            $notification->link = Yii::$app->urlManager->createUrl(['meetings/view', 'id' => $meeting->id]);
            $notification->related_id = $meeting->id;
            $notification->company_id = $meeting->company_id ?? null;
            $notification->created_by = $updatedBy;
            $notification->save(false);
        }

        Yii::info("Notifications sent for updated meeting #{$meeting->id}", __METHOD__);
    }

    /**
     * ✅ Meeting Created
     */
    public static function notifyMeetingCreated($meeting, $uploaderId = null)
    {
        $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
        $uploaderName = $uploader ? $uploader->username : 'A user';

        $companyUsers = Users::find()
            ->where(['company_id' => $meeting->company_id])
            ->andWhere(['status' => 10])
            ->all();

        foreach ($companyUsers as $user) {
            $notification = new Notification();
            $notification->user_id = $user->id;
            $notification->type = Notification::TYPE_MEETING;
            $notification->link = '/meetings/view?id=' . $meeting->id;
            $notification->related_id = $meeting->id;

            if ($user->id == $uploaderId) {
                $notification->title = '✓ Meeting Created Successfully';
                $notification->message = 'Your meeting "' . $meeting->title . '" has been scheduled for ' .
                    Yii::$app->formatter->asDatetime($meeting->meeting_date) . '. All board members have been notified.';
            } else {
                $notification->title = 'New Meeting Scheduled';
                $notification->message = 'A new meeting "' . $meeting->title . '" has been scheduled for ' .
                    Yii::$app->formatter->asDatetime($meeting->meeting_date) . ' by ' . $uploaderName . '.';
            }

            $notification->save();
        }
    }

    /**
     * 📄 Document Upload Notifications
     */
    public static function notifyDocumentUploaded($document, $meeting = null, $uploaderId = null)
    {
        $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
        $uploaderName = $uploader ? $uploader->username : 'A user';

        $companyUsers = Users::find()
            ->where(['company_id' => $document->company_id])
            ->andWhere(['status' => 10])
            ->all();

        foreach ($companyUsers as $user) {
            $notification = new Notification();
            $notification->user_id = $user->id;
            $notification->type = Notification::TYPE_DOCUMENT;
            $notification->link = '/documents/view?id=' . $document->id;
            $notification->related_id = $document->id;

            if ($user->id == $uploaderId) {
                $notification->title = '✓ Document Uploaded Successfully';
                $notification->message = 'Your document "' . $document->file_name . '" has been uploaded';
                if ($meeting) {
                    $notification->message .= ' for the meeting "' . $meeting->title . '"';
                }
                $notification->message .= '.';
            } else {
                $notification->title = 'New Document Available';
                $notification->message = $uploaderName . ' uploaded "' . $document->file_name . '"';
                if ($meeting) {
                    $notification->message .= ' for the meeting "' . $meeting->title . '"';
                }
            }

            $notification->save();
        }
    }

    /**
     * 📑 Document Updated
     */
    public static function notifyDocumentUpdated($document, $meeting = null, $updaterId = null)
    {
        $updater = $updaterId ? Users::findOne($updaterId) : null;
        $updaterName = $updater ? $updater->username : 'A user';

        $companyUsers = Users::find()
            ->where(['company_id' => $document->company_id])
            ->andWhere(['status' => 10])
            ->all();

        foreach ($companyUsers as $user) {
            $notification = new Notification();
            $notification->user_id = $user->id;
            $notification->type = Notification::TYPE_DOCUMENT;
            $notification->link = '/documents/view?id=' . $document->id;
            $notification->related_id = $document->id;

            if ($user->id == $updaterId) {
                $notification->title = '✓ Document Updated Successfully';
                $notification->message = 'Your changes to "' . $document->file_name . '" have been saved.';
            } else {
                $notification->title = 'Document Updated';
                $notification->message = $updaterName . ' updated "' . $document->file_name . '"';
            }

            if ($meeting) {
                $notification->message .= ' for the meeting "' . $meeting->title . '"';
            }

            $notification->save();
        }
    }

    /**
     * ⚖️ Resolution Submitted
     */
    public static function notifyResolutionPending($resolution, $creatorId = null)
    {
        $creator = $creatorId ? Users::findOne($creatorId) : null;
        $creatorName = $creator ? $creator->username : 'A user';

        $companyUsers = Users::find()
            ->where(['company_id' => $resolution->company_id])
            ->andWhere(['status' => 10])
            ->all();

        foreach ($companyUsers as $user) {
            $notification = new Notification();
            $notification->user_id = $user->id;
            $notification->type = Notification::TYPE_RESOLUTION;
            $notification->link = '/resolutions/view?id=' . $resolution->id;
            $notification->related_id = $resolution->id;

            if ($user->id == $creatorId) {
                $notification->title = '✓ Resolution Submitted';
                $notification->message = 'Your resolution "' . $resolution->title . '" has been submitted and is pending review.';
            } else {
                $notification->title = 'Action Required: New Resolution';
                $notification->message = $creatorName . ' submitted resolution "' . $resolution->title . '" for your review.';
            }

            $notification->save();
        }
    }

    /**
     * 📋 Agenda Item Created
     */
    public static function notifyAgendaCreated($agenda, $meeting, $creatorId = null)
    {
        $creator = $creatorId ? Users::findOne($creatorId) : null;
        $creatorName = $creator ? $creator->username : 'A user';

        $companyUsers = Users::find()
            ->where(['company_id' => $meeting->company_id])
            ->andWhere(['status' => 10])
            ->all();

        foreach ($companyUsers as $user) {
            $notification = new Notification();
            $notification->user_id = $user->id;
            $notification->type = Notification::TYPE_AGENDA;
            $notification->link = '/meetings/view?id=' . $meeting->id;
            $notification->related_id = $agenda->id;

            if ($user->id == $creatorId) {
                $notification->title = '✓ Agenda Item Added';
                $notification->message = 'Your agenda item "' . $agenda->title . '" has been added to "' . $meeting->title . '".';
            } else {
                $notification->title = 'New Agenda Item';
                $notification->message = $creatorName . ' added agenda item "' . $agenda->title . '" to "' . $meeting->title . '".';
            }

            $notification->save();
        }
    }

    /** 🔹 Utility Methods */
    public static function getUnreadCount($userId)
    {
        return Notification::find()->where(['user_id' => $userId, 'is_read' => false])->count();
    }

    public static function getRecentNotifications($userId, $limit = 5)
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

    public static function notifySpecificUsers($userIds, $type, $title, $message, $link = null, $relatedId = null)
    {
        foreach ($userIds as $userId) {
            $notification = new Notification();
            $notification->user_id = $userId;
            $notification->type = $type;
            $notification->title = $title;
            $notification->message = $message;
            $notification->link = $link;
            $notification->related_id = $relatedId;
            $notification->save();
        }
    }
}
