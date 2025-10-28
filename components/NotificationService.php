<?php
namespace app\components;

use app\models\Notification;
use app\models\Users;
use yii\db\Expression;
use Yii;

class NotificationService
{
    /**
     * Create notification for meeting creation
     * Uploader gets confirmation, others get notification
     * 
     * @param object $meeting - the meeting model
     * @param int $uploaderId - user who created the meeting
     */
    public static function notifyMeetingCreated($meeting, $uploaderId = null)
    {
        // Get uploader info for personalized messages
        $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
        $uploaderName = $uploader ? $uploader->username : 'A user';
        
        // Get ALL company users (including the uploader)
        $companyUsers = Users::find()
            ->where(['company_id' => $meeting->company_id])
            ->andWhere(['status' => 10]) // Active users only
            ->all();

        foreach ($companyUsers as $user) {
            $notification = new Notification();
            $notification->user_id = $user->id;
            $notification->type = Notification::TYPE_MEETING;
            $notification->link = '/meetings/view?id=' . $meeting->id;
            $notification->related_id = $meeting->id;
            
            // Different message based on whether user is the uploader
            if ($user->id == $uploaderId) {
                // ✅ MESSAGE FOR UPLOADER (Confirmation)
                $notification->title = '✓ Meeting Created Successfully';
                $notification->message = 'Your meeting "' . $meeting->title . '" has been scheduled for ' . 
                                        Yii::$app->formatter->asDatetime($meeting->meeting_date) . 
                                        '. All board members have been notified.';
            } else {
                // 📢 MESSAGE FOR OTHER USERS (Notification)
                $notification->title = 'New Meeting Scheduled';
                $notification->message = 'A new meeting "' . $meeting->title . '" has been scheduled for ' . 
                                        Yii::$app->formatter->asDatetime($meeting->meeting_date) . 
                                        ' by ' . $uploaderName . '.';
            }
            
            $notification->save();
        }
    }

    /**
     * Create notification for document upload
     * Uploader gets confirmation, others get notification
     * 
     * @param object $document - the document model
     * @param object $meeting - optional meeting model if document is for a meeting
     * @param int $uploaderId - user who uploaded the document
     */
    public static function notifyDocumentUploaded($document, $meeting = null, $uploaderId = null)
    {
        // Get uploader info
        $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
        $uploaderName = $uploader ? $uploader->username : 'A user';
        
        // Get ALL company users (including the uploader)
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
                // ✅ MESSAGE FOR UPLOADER (Confirmation)
                $notification->title = '✓ Document Uploaded Successfully';
                $notification->message = 'Your document "' . $document->file_name . '" has been uploaded';
                
                if ($meeting) {
                    $notification->message .= ' for the meeting "' . $meeting->title . '"';
                }
                
                $notification->message .= '. All members can now access it.';
            } else {
                // 📢 MESSAGE FOR OTHER USERS (Notification)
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
     * Create notification for document update
     * 
     * @param object $document - the document model
     * @param object $meeting - optional meeting model
     * @param int $updaterId - user who updated the document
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
                // ✅ MESSAGE FOR UPDATER (Confirmation)
                $notification->title = '✓ Document Updated Successfully';
                $notification->message = 'Your changes to "' . $document->file_name . '" have been saved';
            } else {
                // 📢 MESSAGE FOR OTHER USERS (Notification)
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
     * Create notification for resolution
     * Creator gets confirmation, reviewers get action request
     * 
     * @param object $resolution - the resolution model
     * @param int $creatorId - user who created the resolution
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
                // ✅ MESSAGE FOR CREATOR (Confirmation)
                $notification->title = '✓ Resolution Submitted';
                $notification->message = 'Your resolution "' . $resolution->title . '" has been submitted and is pending review by board members.';
            } else {
                // ⚠️ MESSAGE FOR REVIEWERS (Action Required)
                $notification->title = 'Action Required: New Resolution';
                $notification->message = $creatorName . ' submitted resolution "' . $resolution->title . '" for your review.';
            }
            
            $notification->save();
        }
    }

    /**
     * Create notification for agenda item
     * 
     * @param object $agenda - the agenda model
     * @param object $meeting - the meeting model
     * @param int $creatorId - user who created the agenda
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
                // ✅ MESSAGE FOR CREATOR (Confirmation)
                $notification->title = '✓ Agenda Item Added';
                $notification->message = 'Your agenda item "' . $agenda->title . '" has been added to "' . $meeting->title . '".';
            } else {
                // 📢 MESSAGE FOR OTHER USERS (Notification)
                $notification->title = 'New Agenda Item';
                $notification->message = $creatorName . ' added agenda item "' . $agenda->title . '" to "' . $meeting->title . '".';
            }
            
            $notification->save();
        }
    }

    /**
     * Get unread notification count for a user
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
     * @return int - number of rows updated
     */
    public static function markAllAsRead($userId)
    {
        return Notification::updateAll(
            [
                'is_read' => true, 
                'read_at' => new Expression('NOW()')
            ],
            [
                'user_id' => $userId, 
                'is_read' => false
            ]
        );
    }

    /**
     * Delete old read notifications (cleanup job)
     * Run this via cron job: php yii notification/cleanup
     * 
     * @param int $days - delete notifications older than X days
     * @return int - number of rows deleted
     */
    public static function deleteOldNotifications($days = 30)
    {
        $date = new Expression("NOW() - INTERVAL '$days days'");
        
        return Notification::deleteAll([
            'and',
            ['is_read' => true],
            ['<', 'created_at', $date]
        ]);
    }

    /**
     * Notify specific users (custom notification)
     * 
     * @param array $userIds - array of user IDs to notify
     * @param string $type - notification type
     * @param string $title - notification title
     * @param string $message - notification message
     * @param string $link - link to related content
     * @param int $relatedId - ID of related record
     */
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