<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;

use app\models\{
    Meetings,
    MeetingParticipants,
    AgendaItems,
    Minutes,
    Resolutions,
    ActionItems,
    CustomNotificationForm,
    Users,
    DepartmentMembers,
    MeetingAttendance
};
use app\components\EmailService;
<<<<<<< HEAD
=======
use app\components\NotificationService;  // ← ADDED FOR NOTIFICATION SYSTEM
>>>>>>> 80f686fe32460ce2be054a7fc7eccedd61e680e5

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
                    'save-attendance' => ['POST'],
                ],
            ],
        ];
    }

    // ================== CRUD ACTIONS ==================
    
    public function actionIndex()
    {
        $query = $this->getCompanyQuery(Meetings::class)->orderBy(['start_time' => SORT_DESC]);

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

    // ================== ATTENDANCE ==================

    public function actionAddAttendance($meeting_id, $department_id)
    {
        $meeting = $this->findModel($meeting_id);
        $members = DepartmentMembers::find()->where(['department_id' => $department_id])->with('user')->all();

        if (Yii::$app->request->post()) {
            $attendance = Yii::$app->request->post('attendance', []);
            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Remove previous records for consistency
                MeetingAttendance::deleteAll(['meeting_id' => $meeting_id]);

                foreach ($attendance as $userId => $checked) {
                    if ($checked) {
                        $record = new MeetingAttendance();
                        $record->meeting_id = $meeting_id;
                        $record->user_id = $userId;
                        $record->attended_at = date('Y-m-d H:i:s');
                        if (!$record->save()) {
                            throw new \Exception('Failed to save attendance for user ' . $userId);
                        }
                    }
                }

                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Attendance saved successfully!');
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Error saving attendance: ' . $e->getMessage());
            }

            return $this->redirect(['view', 'id' => $meeting_id]);
        }

        return $this->render('add-attendance', [
            'meeting' => $meeting,
            'members' => $members,
        ]);
    }

    // ================== CUSTOM NOTIFICATIONS ==================

    public function actionSendCustomNotification($id)
    {
        $meeting = $this->findModel($id);
        $participants = $meeting->participants;
        $model = new CustomNotificationForm();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $sentCount = 0;
            $failedCount = 0;

            // Send to participants
            foreach ($model->participants ?? [] as $participantId) {
                $participant = MeetingParticipants::findOne($participantId);
                if ($participant && $this->sendCustomEmail($participant, $model->subject, $model->custom_message)) {
                    $sentCount++;
                } else {
                    $failedCount++;
                }
            }

            // Send to additional users
            foreach ($this->request->post('additional_users', []) as $userId) {
                $user = Users::findOne($userId);
                if ($user && $this->sendCustomEmail($user, $model->subject, $model->custom_message, true)) {
                    $sentCount++;
                } else {
                    $failedCount++;
                }
            }

            Yii::$app->session->setFlash('success', "Sent {$sentCount}, Failed {$failedCount}");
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
            $participantCount = MeetingParticipants::find()->where(['meeting_id' => $meeting->id])->count();

            if ($participantCount === 0) {
                return ['success' => false, 'message' => 'No participants found.', 'sentCount' => 0];
            }

            $emailService = new EmailService();
            $sentCount = $emailService->sendMeetingInvitations($meeting);

            if ($sentCount > 0) {
                $meeting->updateAttributes([
                    'invitations_sent' => true,
                    'invitations_sent_at' => date('Y-m-d H:i:s'),
                ]);
<<<<<<< HEAD
                return ['success' => true, 'message' => "Invitations sent to {$sentCount}", 'sentCount' => $sentCount];
=======
                
                // 🔔 SEND IN-APP NOTIFICATION WHEN INVITATIONS ARE SENT
                NotificationService::notifyMeetingInvitationsSent($meeting, Yii::$app->user->id);

                return [
                    'success' => true,
                    'message' => "Invitations sent to {$sentCount} participant(s).",
                    'sentCount' => $sentCount,
                ];
>>>>>>> 80f686fe32460ce2be054a7fc7eccedd61e680e5
            }

            return ['success' => false, 'message' => 'Failed to send invitations.', 'sentCount' => 0];
        } catch (\Exception $e) {
            Yii::error("Error sending invitations: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage(), 'sentCount' => 0];
        }
    }

    // ================== UTILITIES ==================

    public function actionGetUsers()
    {
        $users = Users::find()->select(['id', 'email', 'first_name', 'last_name', 'profile_pic'])
            ->where(['status' => 1])->andWhere(['IS NOT', 'email', null])->andWhere(['!=', 'email', ''])->all();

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

    // ================== HELPER FUNCTIONS ==================

    protected function findModel($id)
    {
        $model = $this->getCompanyQuery(Meetings::class)->andWhere(['id' => $id])->one();

        if (!$model) {
            throw new NotFoundHttpException('The requested meeting does not exist.');
        }

        return $model;
    }

    private function sendMeetingNotifications($meeting, string $action = 'created'): int
    {
        try {
            $emailService = new EmailService();
            $participants = $meeting->participants;

            if (empty($participants)) return 0;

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

        if (empty($email)) return false;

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
<<<<<<< HEAD
}
=======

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
>>>>>>> 80f686fe32460ce2be054a7fc7eccedd61e680e5
