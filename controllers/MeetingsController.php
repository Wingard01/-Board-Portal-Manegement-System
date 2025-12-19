<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\models\{
    Meetings,
    MeetingParticipants,
    AgendaItems,
    Minutes,
    Resolutions,
    ActionItems,
    CustomNotificationForm,
    Users,
    Documents,
    Committees,
    Departments
};
use app\components\{
    NotificationService
};

/**
 * MeetingsController with Meeting-Based Access Control
 */
class MeetingsController extends CompanyBaseController
{
    // ================== CONSTANTS ==================
    const CALENDAR_GOOGLE  = 'google';
    const CALENDAR_OUTLOOK = 'outlook';
    const CALENDAR_APPLE   = 'apple';
    const CALENDAR_WINDOWS = 'windows';

    // ================== BEHAVIORS ==================
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'send-invitations' => ['POST'],
                    'download-ics' => ['GET'],
                    'get-users' => ['GET'],
                    'get-committees' => ['GET'],
                    'get-departments' => ['GET'],
                ],
            ],
        ];
    }

    // ================== CRUD ACTIONS ==================

    /**
     * Index: Show only meetings user has access to
     */
    public function actionIndex()
    {
        $companyId = Yii::$app->session->get('company_id');
        
        // Use filtered query based on user access
        $query = Meetings::getUserAccessibleQuery(Yii::$app->user->id, $companyId)
            ->orderBy(['start_time' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    /**
     * View: Check access before displaying
     */
    public function actionView($id)
    {
        $meeting = $this->findModel($id);
        
        // Check if user has access
        if (!$meeting->canUserAccess(Yii::$app->user->id)) {
            throw new ForbiddenHttpException('You do not have permission to access this meeting.');
        }

        return $this->render('view', [
            'model' => $meeting,
            'participants' => $meeting->participants,
            'agendaItems' => $meeting->agendaItems,
            'minutes' => $meeting->minutes,
            'resolutions' => $meeting->resolutions,
            'actionItems' => $meeting->actionItems,
        ]);
    }

    /**
     * Create: Notify only eligible users
     */
    public function actionCreate()
    {
        $model = new Meetings();
        
        // Set company_id based on user role
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = Yii::$app->session->get('company_id');
        }
        
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->created_by = Yii::$app->user->id;
                $model->updated_by = Yii::$app->user->id;
                
                // Start transaction to ensure data consistency
                $transaction = Yii::$app->db->beginTransaction();
                
                try {
                    if ($model->save()) {
                        // Meeting types and participants are saved in afterSave() hook
                        
                        // Send notifications to eligible users
                        try {
                            $notificationCount = NotificationService::notifyMeetingCreated($model, Yii::$app->user->id);
                            Yii::info("Sent {$notificationCount} notifications for meeting #{$model->id}", __METHOD__);
                        } catch (\Exception $e) {
                            Yii::error("Failed to send notifications: " . $e->getMessage(), __METHOD__);
                            // Don't fail the whole operation if notifications fail
                        }
                        
                        $transaction->commit();
                        
                        // Build success message with meeting types
                        $typeLabels = array_map(function($type) {
                            return ucfirst($type);
                        }, $model->meeting_types);
                        $typesString = implode(', ', $typeLabels);
                        
                        Yii::$app->session->setFlash('success', 
                            'Meeting created successfully.<br>' .
                            'Meeting Number: <strong>' . $model->meeting_number . '</strong><br>' .
                            'Meeting Types: <strong>' . $typesString . '</strong><br>' .
                            'Participants: <strong>' . count($model->participant_ids) . ' users invited</strong>'
                        );
                        
                        return $this->redirect(['view', 'id' => $model->id]);
                    } else {
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('error', 'Failed to create meeting. Please check the form.');
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error("Error creating meeting: " . $e->getMessage(), __METHOD__);
                    Yii::$app->session->setFlash('error', 'An error occurred while creating the meeting: ' . $e->getMessage());
                }
            }
        }
        
        return $this->render('create', [
            'model' => $model,
            'committees' => $this->getCommitteesList(),
            'departments' => $this->getDepartmentsList(),
            'users' => $this->getUsersList(),
        ]);
    }
    
    protected function getUsersList()
    {
        $companyId = Yii::$app->user->identity->isSuperAdmin() 
            ? null 
            : Yii::$app->session->get('company_id');
        
        $query = Users::find()
            ->where(['status' => 1])  // Active users only
            ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC]);
        
        if ($companyId) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        return \yii\helpers\ArrayHelper::map(
            $query->all(), 
            'id', 
            function($user) {
                $name = trim($user->first_name . ' ' . $user->last_name);
                $email = $user->email;
                $role = isset($user->user_type) ? ucfirst($user->user_type) : '';
                
                return $name . ' (' . $email . ')' . ($role ? ' - ' . $role : '');
            }
        );
    }

    /**
     * Update: Check access + notify eligible users
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check access
        if (!$model->canUserAccess(Yii::$app->user->id)) {
            throw new ForbiddenHttpException('You do not have permission to edit this meeting.');
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->updated_by = Yii::$app->user->id;

            if ($model->save()) {
                // ✅ Send update notifications to eligible users
                try {
                    $notificationCount = NotificationService::notifyMeetingUpdated($model, Yii::$app->user->id);
                    Yii::info("Sent {$notificationCount} update notifications for meeting #{$model->id}", __METHOD__);
                } catch (\Exception $e) {
                    Yii::error("Failed to send notifications: " . $e->getMessage(), __METHOD__);
                }

                Yii::$app->session->setFlash('success', 'Meeting updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to update meeting. Please check the form.');
        }

        return $this->render('update', [
            'model' => $model,
            'committees' => $this->getCommitteesList(),
            'departments' => $this->getDepartmentsList(),
            'users' => $this->getUsersList(),
        ]);
    }

    /**
     * Delete: Check access before deleting
     */
    public function actionDelete($id)
    {
        try {
            $model = $this->findModel($id);
            
            // Check access
            if (!$model->canUserAccess(Yii::$app->user->id)) {
                throw new ForbiddenHttpException('You do not have permission to delete this meeting.');
            }
            
            // ✅ Send cancellation notifications before deleting
            try {
                NotificationService::notifyMeetingCancelled($model, Yii::$app->user->id);
            } catch (\Exception $e) {
                Yii::error("Failed to send cancellation notifications: " . $e->getMessage(), __METHOD__);
            }
            
            $model->delete();

            Yii::$app->session->setFlash('success', 'Meeting deleted successfully.');
        } catch (NotFoundHttpException $e) {
            Yii::$app->session->setFlash('error', 'Meeting not found.');
        } catch (ForbiddenHttpException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    // ================== CALENDAR & INVITATIONS ==================

    public function actionCalendar()
    {
        $companyId = Yii::$app->session->get('company_id');
        
        // Show only meetings user has access to
        $meetings = Meetings::getUserAccessibleQuery(Yii::$app->user->id, $companyId)
            ->where(['>=', 'start_time', date('Y-m-d')])
            ->orderBy(['start_time' => SORT_ASC])
            ->all();

        return $this->render('calendar', ['meetings' => $meetings]);
    }

    /**
     * Send invitations to eligible users
     */
    public function actionSendInvitations($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $meeting = $this->findModel($id);
            
            // Check access
            if (!$meeting->canUserAccess(Yii::$app->user->id)) {
                return ['success' => false, 'message' => 'You do not have permission to send invitations.'];
            }
            
            // ✅ Use NotificationService to send to eligible users
            $sentCount = NotificationService::notifyMeetingInvitationsSent($meeting, Yii::$app->user->id);

            if ($sentCount > 0) {
                return [
                    'success' => true, 
                    'message' => "Invitations sent to {$sentCount} eligible participant(s)."
                ];
            }

            return ['success' => false, 'message' => 'No eligible users found to notify.'];
            
        } catch (\Exception $e) {
            Yii::error("Error sending invitations: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send custom notification
     */
    public function actionSendCustomNotification($id)
    {
        $meeting = $this->findModel($id);
        
        // Check access
        if (!$meeting->canUserAccess(Yii::$app->user->id)) {
            throw new ForbiddenHttpException('You do not have permission to send notifications for this meeting.');
        }
        
        // Get eligible users instead of all participants
        $eligibleUsers = $meeting->getEligibleUsers();
        $model = new CustomNotificationForm();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $sentCount = 0;
            $failedCount = 0;

            // Send to selected participants
            foreach ((array)$model->participants as $participantId) {
                $participant = MeetingParticipants::findOne($participantId);
                if ($participant && $participant->user) {
                    if ($this->sendCustomEmail($participant->user, $model->subject, $model->custom_message, $meeting)) {
                        $sentCount++;
                    } else {
                        $failedCount++;
                    }
                } else {
                    $failedCount++;
                }
            }

            // Send to additional selected users
            foreach ((array)$this->request->post('additional_users', []) as $userId) {
                $user = Users::findOne($userId);
                if ($user && $this->sendCustomEmail($user, $model->subject, $model->custom_message, $meeting)) {
                    $sentCount++;
                } else {
                    $failedCount++;
                }
            }

            if ($sentCount) Yii::$app->session->setFlash('success', "Sent {$sentCount} notifications.");
            if ($failedCount) Yii::$app->session->setFlash('error', "Failed to send {$failedCount} notifications.");

            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('send-custom-notification', [
            'meeting' => $meeting,
            'eligibleUsers' => $eligibleUsers,
            'model' => $model,
        ]);
    }

    // ================== CALENDAR SYNC ==================

    public function actionSyncToCalendar($id)
    {
        $meeting = $this->findModel($id);
        
        // Check access
        if (!$meeting->canUserAccess(Yii::$app->user->id)) {
            throw new ForbiddenHttpException('You do not have permission to access this meeting.');
        }

        if ($this->request->isPost) {
            $calendarType = $this->request->post('calendar_type');

            return match ($calendarType) {
                self::CALENDAR_GOOGLE  => $this->redirect($this->generateGoogleCalendarUrl($meeting)),
                self::CALENDAR_OUTLOOK => $this->redirect($this->generateOutlookCalendarUrl($meeting)),
                self::CALENDAR_APPLE,
                self::CALENDAR_WINDOWS => $this->redirect(['download-ics', 'id' => $meeting->id]),
                default => Yii::$app->session->setFlash('error', 'Invalid calendar type selected.')
            };
        }

        return $this->render('sync-to-calendar', [
            'meeting' => $meeting,
            'googleUrl' => $this->generateGoogleCalendarUrl($meeting),
            'outlookUrl' => $this->generateOutlookCalendarUrl($meeting),
            'appleUrl' => $this->generateAppleCalendarUrl($meeting),
            'windowsUrl' => $this->generateWindowsCalendarUrl($meeting),
            'icsContent' => $this->generateIcsContent($meeting),
        ]);
    }

    public function actionDownloadIcs($id)
    {
        $meeting = $this->findModel($id);
        
        // Check access
        if (!$meeting->canUserAccess(Yii::$app->user->id)) {
            throw new ForbiddenHttpException('You do not have permission to access this meeting.');
        }
        
        $icsContent = $this->generateIcsContent($meeting);

        return Yii::$app->response->sendContentAsFile(
            $icsContent,
            $meeting->meeting_number . '_' . $meeting->title . '.ics',
            ['mimeType' => 'text/calendar', 'inline' => false]
        );
    }

    // ================== AJAX ENDPOINTS ==================

    public function actionGetUsers()
    {
        $companyId = Yii::$app->session->get('company_id');
        
        $users = Users::find()
            ->select(['id', 'email', 'first_name', 'last_name', 'profile_picture'])
            ->where(['company_id' => $companyId, 'status' => 10])
            ->andWhere(['IS NOT', 'email', null])
            ->andWhere(['!=', 'email', ''])
            ->all();

        $output = '';
        foreach ($users as $user) {
            $fullName = trim($user->first_name . ' ' . $user->last_name);
            if (empty($fullName)) $fullName = $user->username;
            $profilePic = $this->getUserProfilePic($user, $fullName);

            $output .= '
                <div class="form-check mb-3 d-flex align-items-center" style="padding:8px; border-bottom:1px solid #ecf0f1;">
                    ' . $profilePic . '
                    ' . Html::checkbox("additional_users[]", false, [
                        'value' => $user->id,
                        'class' => 'form-check-input user-checkbox',
                        'id' => 'user-' . $user->id,
                        'style' => 'transform:scale(1.2);margin-right:10px;'
                    ]) . '
                    <label class="form-check-label" for="user-' . $user->id . '">
                        <strong>' . Html::encode($fullName) . '</strong>
                        - <span style="color:#3498db;">' . Html::encode($user->email) . '</span>
                    </label>
                </div>';
        }

        return $output ?: '<p class="text-muted">No users found.</p>';
    }

    public function actionGetCommittees()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $companyId = Yii::$app->session->get('company_id');
        
        $committees = Committees::find()
            ->where(['company_id' => $companyId])
            ->select(['id', 'name'])
            ->asArray()
            ->all();

        return ['committees' => $committees];
    }

    public function actionGetDepartments()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $companyId = Yii::$app->session->get('company_id');
        
        $departments = Departments::find()
            ->where(['company_id' => $companyId])
            ->select(['id', 'name'])
            ->asArray()
            ->all();

        return ['departments' => $departments];
    }

    // ================== HELPERS ==================

    private function getCommitteesList()
    {
        $companyId = Yii::$app->session->get('company_id');
        
        return ArrayHelper::map(
            Committees::find()
                ->where(['company_id' => $companyId])
                ->orderBy(['name' => SORT_ASC])
                ->all(),
            'id',
            'name'
        );
    }

    private function getDepartmentsList()
    {
        $companyId = Yii::$app->session->get('company_id');
        
        return ArrayHelper::map(
            Departments::find()
                ->where(['company_id' => $companyId])
                ->orderBy(['name' => SORT_ASC])
                ->all(),
            'id',
            'name'
        );
    }

    private function generateGoogleCalendarUrl($meeting): string
    {
        $params = [
            'action' => 'TEMPLATE',
            'text' => $meeting->title . ' [' . $meeting->meeting_number . ']',
            'dates' => date('Ymd\THi00\Z', strtotime($meeting->start_time)) . '/' .
                       date('Ymd\THi00\Z', strtotime($meeting->end_time)),
            'details' => $meeting->description ?? '',
            'location' => $meeting->location ?? ($meeting->virtual_meeting_link ?? ''),
        ];
        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    private function generateOutlookCalendarUrl($meeting): string
    {
        $params = [
            'rru' => 'addevent',
            'subject' => $meeting->title . ' [' . $meeting->meeting_number . ']',
            'startdt' => date('Y-m-d\TH:i:s', strtotime($meeting->start_time)),
            'enddt' => date('Y-m-d\TH:i:s', strtotime($meeting->end_time)),
            'body' => $meeting->description ?? '',
            'location' => $meeting->location ?? ($meeting->virtual_meeting_link ?? ''),
        ];
        return 'https://outlook.live.com/calendar/0/deeplink/compose?' . http_build_query($params);
    }

    private function generateAppleCalendarUrl($meeting): string
    {
        return $this->generateIcsFileDownloadUrl($meeting);
    }

    private function generateWindowsCalendarUrl($meeting): string
    {
        return $this->generateIcsFileDownloadUrl($meeting);
    }

    private function generateIcsFileDownloadUrl($meeting): string
    {
        return Yii::$app->urlManager->createUrl(['meetings/download-ics', 'id' => $meeting->id]);
    }

    private function generateIcsContent($meeting): string
    {
        $location = $meeting->location ?? '';
        if ($meeting->virtual_meeting_link) {
            $location = ($location ? $location . ' / ' : '') . $meeting->virtual_meeting_link;
        }

        $ics  = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//BoardPortal//Meetings//EN\r\nBEGIN:VEVENT\r\n";
        $ics .= "UID:" . $meeting->meeting_number . "@boardportal\r\n";
        $ics .= "SUMMARY:" . $this->escapeIcsText($meeting->title) . "\r\n";
        $ics .= "DESCRIPTION:" . $this->escapeIcsText($meeting->description ?? '') . "\r\n";
        $ics .= "LOCATION:" . $this->escapeIcsText($location) . "\r\n";
        $ics .= "DTSTART:" . gmdate('Ymd\THis\Z', strtotime($meeting->start_time)) . "\r\n";
        $ics .= "DTEND:" . gmdate('Ymd\THis\Z', strtotime($meeting->end_time)) . "\r\n";
        $ics .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";
        return $ics;
    }

    private function escapeIcsText(?string $text): string
    {
        if (empty($text)) return '';
        return str_replace(
            [',', ';', '\\', "\r\n", "\n"],
            ['\,', '\;', '\\\\', '\\n', '\\n'],
            $text
        );
    }

    private function sendCustomEmail($user, string $subject, string $message, $meeting): bool
    {
        $email = $user->email;
        $name = trim($user->first_name . ' ' . $user->last_name);
        if (empty($name)) $name = $user->username;

        if (empty($email)) return false;

        try {
            $emailBody = $this->renderPartial('@app/views/email/custom-notification', [
                'participantName' => $name,
                'message' => $message,
                'meeting' => $meeting,
            ]);

            return Yii::$app->mailer->compose()
                ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name])
                ->setTo($email)
                ->setSubject($subject)
                ->setHtmlBody($emailBody)
                ->send();
        } catch (\Exception $e) {
            Yii::error("Failed to send email to {$email}: " . $e->getMessage());
            return false;
        }
    }

    private function getUserProfilePic($user, string $fullName): string
    {
        $path = $user->profile_picture
            ? Yii::getAlias('@web/uploads/profile-pictures/' . $user->profile_picture)
            : Yii::getAlias('@web/images/default-avatar.png');

        return Html::img($path, [
            'class' => 'rounded-circle me-2',
            'width' => 30,
            'height' => 30,
            'alt' => $fullName,
        ]);
    }

    // ================== MODEL FINDER WITH ACCESS CHECK ==================

    protected function findModel($id)
    {
        $companyId = Yii::$app->session->get('company_id');
        
        $model = Meetings::find()
            ->where(['id' => $id])
            ->andWhere(['company_id' => $companyId])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('The requested meeting does not exist.');
        }

        return $model;
    }
}