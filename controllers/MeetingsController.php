<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;   
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use app\models\Meetings;
use app\models\MeetingParticipants;
use app\models\AgendaItems;
use app\models\Minutes;
use app\models\Resolutions;
use app\models\ActionItems;
use app\models\CustomNotificationForm;
use app\models\Users;
use app\components\EmailService;
use app\components\NotificationService;  // ← ADDED FOR NOTIFICATION SYSTEM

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
                ],
            ],
        ];
    }

    // ================== CRUD ACTIONS ==================

    public function actionIndex()
    {
        $query = $this->getCompanyQuery(Meetings::class)
            ->orderBy(['start_time' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }
    

    public function actionView($id)
    {
        $meeting = $this->findModel($id);

        return $this->render('view', [
            'model' => $meeting,
            'participants' => $meeting->participants,
            'agendaItems' => $meeting->agendaItems,
            'minutes' => $meeting->minutes,
            'resolutions' => $meeting->resolutions,
            'actionItems' => $meeting->actionItems,
        ]);
    }

    public function actionCreate()
    {
        $model = new Meetings();

        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = Yii::$app->session->get('company_id');
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->created_by = Yii::$app->user->id;
            $model->updated_by = Yii::$app->user->id;

            if ($model->save()) {
                // Send email notifications (your existing system)
                $this->sendMeetingNotifications($model, 'created');
                
                // 🔔 SEND IN-APP NOTIFICATIONS
                // Creator gets confirmation, others get notification
                NotificationService::notifyMeetingCreated($model, Yii::$app->user->id);
                
                Yii::$app->session->setFlash('success', 'Meeting created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to create meeting. Please check the form.');
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->updated_by = Yii::$app->user->id;

            if ($model->save()) {
                // Send email notifications (your existing system)
                $this->sendMeetingNotifications($model, 'updated');
                
                // 🔔 SEND IN-APP NOTIFICATIONS FOR UPDATE
                NotificationService::notifyMeetingUpdated($model, Yii::$app->user->id);
                
                Yii::$app->session->setFlash('success', 'Meeting updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to update meeting. Please check the form.');
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        if ($model->delete()) {
            // 🔔 OPTIONAL: Notify users that meeting was cancelled/deleted
            NotificationService::notifyMeetingCancelled($model, Yii::$app->user->id);
            
            Yii::$app->session->setFlash('success', 'Meeting deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete meeting.');
        }
        
        return $this->redirect(['index']);
    }

    // ================== NOTIFICATION ACTIONS ==================

    public function actionSendCustomNotification($id)
    {
        $meeting = $this->findModel($id);
        $participants = $meeting->participants;
        $model = new CustomNotificationForm();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $sentCount = 0;
            $failedCount = 0;

            if (!empty($model->participants)) {
                foreach ($model->participants as $participantId) {
                    $participant = MeetingParticipants::findOne($participantId);
                    if ($participant && $this->sendCustomEmail($participant, $model->subject, $model->custom_message)) {
                        $sentCount++;
                    } else {
                        $failedCount++;
                    }
                }
            }

            $additionalUsers = $this->request->post('additional_users', []);
            if (!empty($additionalUsers)) {
                foreach ($additionalUsers as $userId) {
                    $user = Users::findOne($userId);
                    if ($user && $this->sendCustomEmail($user, $model->subject, $model->custom_message, true)) {
                        $sentCount++;
                    } else {
                        $failedCount++;
                    }
                }
            }

            if ($sentCount > 0) {
                Yii::$app->session->setFlash('success', "Successfully sent {$sentCount} notifications.");
            }
            if ($failedCount > 0) {
                Yii::$app->session->setFlash('error', "Failed to send {$failedCount} notifications.");
            }

            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('send-custom-notification', [
            'meeting' => $meeting,
            'participants' => $participants,
            'model' => $model,
        ]);
    }

    public function actionSendInvitations($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $meeting = $this->findModel($id);
            $participantCount = MeetingParticipants::find()
                ->where(['meeting_id' => $meeting->id])
                ->count();

            if ($participantCount === 0) {
                return [
                    'success' => false,
                    'message' => 'No participants found for this meeting.',
                    'sentCount' => 0,
                ];
            }

            $emailService = new EmailService();
            $sentCount = $emailService->sendMeetingInvitations($meeting);

            if ($sentCount > 0) {
                $meeting->updateAttributes([
                    'invitations_sent' => true,
                    'invitations_sent_at' => date('Y-m-d H:i:s'),
                ]);
                
                // 🔔 SEND IN-APP NOTIFICATION WHEN INVITATIONS ARE SENT
                NotificationService::notifyMeetingInvitationsSent($meeting, Yii::$app->user->id);

                return [
                    'success' => true,
                    'message' => "Invitations sent to {$sentCount} participant(s).",
                    'sentCount' => $sentCount,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to send invitations. Check configuration.',
                'sentCount' => 0,
            ];
        } catch (\Exception $e) {
            Yii::error("Error sending invitations: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'sentCount' => 0,
            ];
        }
    }

    public function actionGetUsers()
    {
        $users = Users::find()
            ->select(['id', 'email', 'first_name', 'last_name', 'profile_pic'])
            ->where(['status' => 1])
            ->andWhere(['IS NOT', 'email', null])
            ->andWhere(['!=', 'email', ''])
            ->all();

        $output = '';
        foreach ($users as $user) {
            $fullName = trim($user->first_name . ' ' . $user->last_name);
            $profilePic = $this->getUserProfilePic($user, $fullName);

            $output .= '
            <div class="form-check mb-3 d-flex align-items-center" style="padding: 8px; border-bottom: 1px solid #ecf0f1;">
                ' . $profilePic . '
                ' . Html::checkbox("additional_users[]", false, [
                    'value' => $user->id,
                    'class' => 'form-check-input user-checkbox',
                    'id' => 'user-' . $user->id,
                    'style' => 'transform: scale(1.2); margin-right: 10px;'
                ]) . '
                <label class="form-check-label" for="user-' . $user->id . '" style="color: #2c3e50; font-size: 14px;">
                    <strong>' . Html::encode($fullName) . '</strong>
                    - <span style="color: #3498db;">' . Html::encode($user->email) . '</span>
                </label>
            </div>';
        }

        return $output ?: '<p class="text-muted">No users found.</p>';
    }

    // ================== CALENDAR ACTIONS ==================

    public function actionSyncToCalendar($id)
    {
        $meeting = $this->findModel($id);

        if ($this->request->isPost) {
            $calendarType = $this->request->post('calendar_type');

            switch ($calendarType) {
                case self::CALENDAR_GOOGLE:
                    return $this->redirect($this->generateGoogleCalendarUrl($meeting));

                case self::CALENDAR_OUTLOOK:
                    return $this->redirect($this->generateOutlookCalendarUrl($meeting));

                case self::CALENDAR_APPLE:
                case self::CALENDAR_WINDOWS:
                    return $this->redirect(['download-ics', 'id' => $meeting->id]);

                default:
                    Yii::$app->session->setFlash('error', 'Invalid calendar type selected.');
            }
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
        $icsContent = $this->generateIcsContent($meeting);

        return Yii::$app->response->sendContentAsFile(
            $icsContent,
            $meeting->title . '.ics',
            ['mimeType' => 'text/calendar', 'inline' => false]
        );
    }

    private function generateGoogleCalendarUrl($meeting): string
    {
        $params = [
            'action' => 'TEMPLATE',
            'text' => $meeting->title,
            'dates' => date('Ymd\THi00\Z', strtotime($meeting->start_time)) . '/' .
                       date('Ymd\THi00\Z', strtotime($meeting->end_time)),
            'details' => $meeting->description ?? '',
            'location' => $meeting->location ?? '',
        ];
        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    private function generateOutlookCalendarUrl($meeting): string
    {
        $params = [
            'rru' => 'addevent',
            'subject' => $meeting->title,
            'startdt' => date('Y-m-d\TH:i:s', strtotime($meeting->start_time)),
            'enddt' => date('Y-m-d\TH:i:s', strtotime($meeting->end_time)),
            'body' => $meeting->description ?? '',
            'location' => $meeting->location ?? '',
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
        $ics  = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//BoardPortal//Meetings//EN\r\nBEGIN:VEVENT\r\n";
        $ics .= "UID:" . uniqid() . "@boardportal\r\n";
        $ics .= "SUMMARY:" . $this->escapeIcsText($meeting->title) . "\r\n";
        $ics .= "DESCRIPTION:" . $this->escapeIcsText($meeting->description ?? '') . "\r\n";
        $ics .= "LOCATION:" . $this->escapeIcsText($meeting->location ?? '') . "\r\n";
        $ics .= "DTSTART:" . gmdate('Ymd\THis\Z', strtotime($meeting->start_time)) . "\r\n";
        $ics .= "DTEND:" . gmdate('Ymd\THis\Z', strtotime($meeting->end_time)) . "\r\n";
        $ics .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";
        return $ics;
    }

    private function escapeIcsText(?string $text): string
    {
        if (empty($text)) return '';
        $text = str_replace(["\r\n", "\n"], "\\n", $text);
        $text = str_replace([',', ';', '\\'], ['\,', '\;', '\\\\'], $text);
        return $text;
    }

    // ================== EMAIL HELPERS ==================

    private function sendMeetingNotifications($meeting, string $action = 'created'): int
    {
        try {
            $emailService = new EmailService();
            $participants = $meeting->participants;

            if (empty($participants)) {
                return 0;
            }

            return match ($action) {
                'created' => $emailService->sendMeetingInvitations($meeting, $participants),
                'updated' => $emailService->sendMeetingUpdates($meeting, $participants),
                default => 0,
            };
        } catch (\Exception $e) {
            Yii::error("Failed to send notifications: " . $e->getMessage());
            return 0;
        }
    }

    private function sendCustomEmail($participant, string $subject, string $message, bool $isSystemUser = false): bool
    {
        $email = $isSystemUser ? $participant->email : $participant->getParticipantEmail();
        $name  = $isSystemUser ? trim($participant->first_name . ' ' . $participant->last_name) : $participant->getParticipantName();

        if (empty($email)) {
            return false;
        }

        try {
            $meetingId = $this->request->get('id');
            $meeting   = $this->findModel($meetingId);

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
        $path = $user->profile_pic
            ? Yii::getAlias('@web/uploads/profile/' . $user->profile_pic)
            : Yii::getAlias('@web/images/default-avatar.png');

        return Html::img($path, [
            'class' => 'rounded-circle me-2',
            'width' => 30,
            'height' => 30,
            'alt' => $fullName,
        ]);
    }

    // ================== FIND MODEL ==================

    protected function findModel($id)
    {
        $model = $this->getCompanyQuery(Meetings::class)
            ->andWhere(['id' => $id])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('The requested meeting does not exist.');
        }

        return $model;
    }
}