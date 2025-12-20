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
     * ✅ Meeting Created
     * 
     * @param Meetings $meeting
     * @param int|null $uploaderId
     * @return void
     */
    public static function notifyMeetingCreated($meeting, $uploaderId = null)
    {
        try {
            Yii::info("=== notifyMeetingCreated STARTED ===", __METHOD__);
            Yii::info("Meeting ID: {$meeting->id}, Company ID: {$meeting->company_id}, Uploader: {$uploaderId}", __METHOD__);
            
            $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
            $uploaderName = $uploader ? $uploader->username : 'A user';

            // Get all active users in the company
            $companyUsers = Users::find()
                ->where(['company_id' => $meeting->company_id])
                ->andWhere(['OR',
                    ['status' => 10],
                    ['status' => 'active'],
                    ['status' => '10']
                ])
                ->all();

            if (empty($companyUsers)) {
                Yii::warning("No company users found for meeting #{$meeting->id}", __METHOD__);
                return;
            }

            Yii::info("Found " . count($companyUsers) . " company users to notify", __METHOD__);

            $successCount = 0;
            foreach ($companyUsers as $user) {
                $isCreator = ($user->id == $uploaderId);
                
                $notificationData = [
                    'user_id' => $user->id,
                    'type' => Notification::TYPE_MEETING,
                    'link' => '/meetings/view?id=' . $meeting->id,
                    'related_id' => $meeting->id,
                    'company_id' => $meeting->company_id,
                    'created_by' => $uploaderId,
                ];

                if ($isCreator) {
                    $notificationData['title'] = '✓ Meeting Created Successfully';
                    $notificationData['message'] = sprintf(
                        'Your meeting "%s" has been scheduled for %s. All board members have been notified.',
                        $meeting->title,
                        Yii::$app->formatter->asDatetime($meeting->start_time)
                    );
                } else {
                    $notificationData['title'] = 'New Meeting Scheduled';
                    $notificationData['message'] = sprintf(
                        'A new meeting "%s" has been scheduled for %s by %s.',
                        $meeting->title,
                        Yii::$app->formatter->asDatetime($meeting->start_time),
                        $uploaderName
                    );
                }

                if (self::createNotification($notificationData)) {
                    $successCount++;
                }
            }

            Yii::info("Successfully created {$successCount} notifications for meeting #{$meeting->id}", __METHOD__);
        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingCreated: " . $e->getMessage(), __METHOD__);
            Yii::error("Stack trace: " . $e->getTraceAsString(), __METHOD__);
        }
    }

    /**
     * 🔔 Meeting Updated
     * 
     * @param Meetings $meeting
     * @param int $updatedBy
     * @return void
     */
    public static function notifyMeetingUpdated(Meetings $meeting, $updatedBy)
    {
        try {
            $updater = Users::findOne($updatedBy);
            $updaterName = $updater ? $updater->username : 'Someone';
            $participants = $meeting->participants ?? [];

            if (empty($participants)) {
                Yii::warning("No participants found for meeting #{$meeting->id}", __METHOD__);
                return;
            }

            $successCount = 0;
            foreach ($participants as $participant) {
                // Skip the person who made the update
                if ($participant->user_id == $updatedBy) {
                    continue;
                }

                // Check if user is active
                $user = Users::findOne($participant->user_id);
                if (!$user || !self::isUserActive($user)) {
                    continue;
                }

                if (self::createNotification([
                    'user_id' => $participant->user_id,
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
        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingUpdated: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * ❌ Meeting Cancelled
     * 
     * @param Meetings $meeting
     * @param int $cancelledBy
     * @return void
     */
    public static function notifyMeetingCancelled($meeting, $cancelledBy)
    {
        try {
            $canceller = Users::findOne($cancelledBy);
            $cancellerName = $canceller ? $canceller->username : 'Someone';
            $participants = $meeting->participants ?? [];

            $successCount = 0;
            if (empty($participants)) {
                // If no participants, notify all active company users
                $companyUsers = Users::find()
                    ->where(['company_id' => $meeting->company_id])
                    ->andWhere(['OR',
                        ['status' => 10],
                        ['status' => 'active'],
                        ['status' => '10']
                    ])
                    ->all();

                foreach ($companyUsers as $user) {
                    if ($user->id == $cancelledBy) continue;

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
            } else {
                foreach ($participants as $participant) {
                    if ($participant->user_id == $cancelledBy) continue;

                    $user = Users::findOne($participant->user_id);
                    if (!$user || !self::isUserActive($user)) {
                        continue;
                    }

                    if (self::createNotification([
                        'user_id' => $participant->user_id,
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
            }

            Yii::info("Sent {$successCount} cancellation notifications for meeting #{$meeting->id}", __METHOD__);
        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingCancelled: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * 📧 Meeting Invitations Sent
     * 
     * @param Meetings $meeting
     * @param int $sentBy
     * @return void
     */
    public static function notifyMeetingInvitationsSent($meeting, $sentBy)
    {
        try {
            $participants = $meeting->participants ?? [];

            if (empty($participants)) {
                Yii::warning("No participants to notify for meeting #{$meeting->id}", __METHOD__);
                return;
            }

            $successCount = 0;
            foreach ($participants as $participant) {
                $user = Users::findOne($participant->user_id);
                if (!$user || !self::isUserActive($user)) {
                    continue;
                }

                if (self::createNotification([
                    'user_id' => $participant->user_id,
                    'type' => Notification::TYPE_MEETING,
                    'title' => 'Meeting Invitation Sent',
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
        } catch (\Exception $e) {
            Yii::error("Error in notifyMeetingInvitationsSent: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * 📄 Document Created (alias for uploaded)
     * 
     * @param object $document
     * @param int|null $uploaderId
     * @param Meetings|null $meeting
     * @return void
     */
    public static function notifyDocumentCreated($document, $uploaderId = null, $meeting = null)
    {
        // Just call the upload method with reordered params
        self::notifyDocumentUploaded($document, $meeting, $uploaderId);
    }

    /**
     * 📄 Document Uploaded
     * 
     * @param object $document
     * @param Meetings|null $meeting
     * @param int|null $uploaderId
     * @return void
     */
   public static function notifyDocumentUploaded($document, $meeting = null, $uploaderId = null)
    {
        try {
            $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
            $uploaderName = $uploader ? $uploader->username : 'A user';

            $companyUsers = Users::find()
                ->where(['company_id' => $document->company_id])
                ->andWhere(['OR',
                    ['status' => 10],
                    ['status' => 'active'],
                    ['status' => '10']
                ])
                ->all();

            $successCount = 0;
            foreach ($companyUsers as $user) {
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
            // ================= EMAIL NOTIFICATION =================

$emailSubject = 'New Document Uploaded';

$emailBody = "
    <p>Hello,</p>
    <p><strong>{$uploaderName}</strong> uploaded a new document.</p>
    <ul>
        <li><strong>File:</strong> {$document->file_name}</li>
    </ul>
    <p>
        <a href='" . Yii::$app->urlManager->createAbsoluteUrl([
            'documents/view',
            'id' => $document->id
        ]) . "'>
            View Document
        </a>
    </p>
    <br>
    <p>Regards,<br>" . Yii::$app->name . "</p>
";

// exclude uploader from email (recommended)
$emailUsers = array_filter($companyUsers, function ($user) use ($uploaderId) {
    return $user->id != $uploaderId;
});

// send emails
 Yii::$app->notificationMailer
            ->sendDocumentUpdatedNotification($document, $meeting, $uploader);

        } catch (\Exception $e) {
            Yii::error("Error in notifyDocumentUploaded: " . $e->getMessage(), __METHOD__);
        }
    }

    

    /**
     * 📑 Document Updated
     * 
     * @param object $document
     * @param Meetings|null $meeting
     * @param int|null $updaterId
     * @return void
     */

      public static function notifyDocumentUpdated($document, $meeting = null, $updaterId = null)
     {
    try {
        $updater = $updaterId ? Users::findOne($updaterId) : null;
        $updaterName = $updater ? $updater->username : 'A user';

        $companyUsers = Users::find()
            ->where(['company_id' => $document->company_id])
            ->andWhere(['OR',
                ['status' => 10],
                ['status' => 'active'],
                ['status' => '10']
            ])
            ->all();

        $successCount = 0;
        foreach ($companyUsers as $user) {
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

        // --------- EMAIL NOTIFICATION --------------------

        $emailSubject = 'Document Updated';

        $emailBody = "
            <p>Hello,</p>
            <p><strong>{$updaterName}</strong> updated a document.</p>
            <ul>
                <li><strong>File:</strong> {$document->file_name}</li>
            </ul>
            " . ($meeting ? "<p><strong>Meeting:</strong> {$meeting->title}</p>" : "") . "
            <p>
                <a href='" . Yii::$app->urlManager->createAbsoluteUrl([
                    'documents/view',
                    'id' => $document->id
                ]) . "'>
                    View Document
                </a>
            </p>
            <br>
            <p>Regards,<br>" . Yii::$app->name . "</p>
        ";

        // exclude updater from email
        $emailUsers = array_filter($companyUsers, function ($user) use ($updaterId) {
            return $user->id != $updaterId;
        });
  Yii::$app->notificationMailer
            ->sendDocumentUpdatedNotification($document, $meeting, $uploader);

    } catch (\Exception $e) {
        Yii::error("Error in notifyDocumentUpdated: " . $e->getMessage(), __METHOD__);
    }
}


    /**
     * 📑 Board Papers Uploaded
     * 
     * @param Meetings $meeting
     * @param int|null $uploaderId
     * @return void
     */
    public static function notifyPapersUploaded($meeting, $uploaderId = null)
    {
        try {
            $uploader = $uploaderId ? Users::findOne($uploaderId) : null;
            $uploaderName = $uploader ? $uploader->username : 'A user';

            $companyUsers = Users::find()
                ->where(['company_id' => $meeting->company_id])
                ->andWhere(['OR',
                    ['status' => 10],
                    ['status' => 'active'],
                    ['status' => '10']
                ])
                ->all();

            $successCount = 0;
            foreach ($companyUsers as $user) {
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
        } catch (\Exception $e) {
            Yii::error("Error in notifyPapersUploaded: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * 📑 Board Papers Updated
     * 
     * @param Meetings $meeting
     * @param int|null $updaterId
     * @return void
     */
    public static function notifyPapersUpdated($meeting, $updaterId = null)
    {
        try {
            $updater = $updaterId ? Users::findOne($updaterId) : null;
            $updaterName = $updater ? $updater->username : 'A user';

            $companyUsers = Users::find()
                ->where(['company_id' => $meeting->company_id])
                ->andWhere(['OR',
                    ['status' => 10],
                    ['status' => 'active'],
                    ['status' => '10']
                ])
                ->all();

            $successCount = 0;
            foreach ($companyUsers as $user) {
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
        } catch (\Exception $e) {
            Yii::error("Error in notifyPapersUpdated: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * ⚖️ Resolution Submitted
     * 
     * @param object $resolution
     * @param int|null $creatorId
     * @return void
     */
    public static function notifyResolutionPending($resolution, $creatorId = null)
    {
        try {
            $creator = $creatorId ? Users::findOne($creatorId) : null;
            $creatorName = $creator ? $creator->username : 'A user';

            $companyUsers = Users::find()
                ->where(['company_id' => $resolution->company_id])
                ->andWhere(['OR',
                    ['status' => 10],
                    ['status' => 'active'],
                    ['status' => '10']
                ])
                ->all();

            $successCount = 0;
            foreach ($companyUsers as $user) {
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
        } catch (\Exception $e) {
            Yii::error("Error in notifyResolutionPending: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * 📋 Agenda Item Created
     * 
     * @param object $agenda
     * @param Meetings $meeting
     * @param int|null $creatorId
     * @return void
     */
    public static function notifyAgendaCreated($agenda, $meeting, $creatorId = null)
    {
        try {
            $creator = $creatorId ? Users::findOne($creatorId) : null;
            $creatorName = $creator ? $creator->username : 'A user';

            $companyUsers = Users::find()
                ->where(['company_id' => $meeting->company_id])
                ->andWhere(['OR',
                    ['status' => 10],
                    ['status' => 'active'],
                    ['status' => '10']
                ])
                ->all();

            $successCount = 0;
            foreach ($companyUsers as $user) {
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
        } catch (\Exception $e) {
            Yii::error("Error in notifyAgendaCreated: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * 🔹 Get unread count for a user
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
     * 🔹 Get recent notifications for a user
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
     * 🔹 Mark all notifications as read for a user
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
     * 🔹 Delete old read notifications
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
     * 🔹 Notify specific users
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

    /**
 * 📧 Send email notification to users
 *
 * @param Users[] $users
 * @param string $subject
 * @param string $htmlBody
 * @return void
 */
private static function sendEmail(array $users, string $subject, string $htmlBody)
{
    foreach ($users as $user) {
        if (empty($user->email)) {
            continue;
        }

        try {
            Yii::$app->mailer->compose()
                ->setTo($user->email)
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name])
                ->setSubject($subject)
                ->setHtmlBody($htmlBody)
                ->send();
        } catch (\Exception $e) {
            Yii::error(
                "Email failed for {$user->email}: " . $e->getMessage(),
                __METHOD__
            );
        }
    }
}

}
