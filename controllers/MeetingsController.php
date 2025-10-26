<?php

namespace app\controllers;

use Yii;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\{
    Meetings,
    MeetingParticipants,
    AgendaItems,
    Minutes,
    Resolutions,
    ActionItems
};
use app\components\EmailService;

class MeetingsController extends CompanyBaseController
{
    /** ================== BEHAVIORS ================== **/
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
                ],
            ],
        ];
    }

    /** ================== INDEX ================== **/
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

    /** ================== VIEW ================== **/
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

    /** ================== CREATE ================== **/
    public function actionCreate()
    {
        $model = new Meetings();

        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = Yii::$app->session->get('company_id');
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->created_by = Yii::$app->user->id;
            $model->updated_by = Yii::$app->user->id;

            if ($model->save()) {
                $this->sendMeetingNotifications($model, 'created');
                Yii::$app->session->setFlash('success', 'Meeting created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to create meeting.');
        }

        return $this->render('create', ['model' => $model]);
    }

    /** ================== UPDATE ================== **/
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->updated_by = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->sendMeetingNotifications($model, 'updated');
            Yii::$app->session->setFlash('success', 'Meeting updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    /** ================== DELETE ================== **/
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Meeting deleted successfully.');
        return $this->redirect(['index']);
    }

    /** ================== EMAIL NOTIFICATIONS ================== **/
    private function sendMeetingNotifications($meeting, $action = 'created')
    {
        try {
            $emailService = new EmailService();
            $participants = $meeting->participants;

            if (empty($participants)) {
                Yii::info("No participants found for meeting {$meeting->id}");
                return 0;
            }

            $sentCount = 0;
            if ($action === 'created') {
                $sentCount = $emailService->sendMeetingInvitations($meeting, $participants);
            } elseif ($action === 'updated') {
                $sentCount = $emailService->sendMeetingUpdates($meeting, $participants);
            }

            if ($sentCount > 0) {
                Yii::$app->session->setFlash('info', "Meeting notifications sent to {$sentCount} participant(s).");
            }

            return $sentCount;

        } catch (\Exception $e) {
            Yii::error("Failed to send meeting notifications: " . $e->getMessage());
            Yii::$app->session->setFlash('warning', 'Meeting saved but failed to send notifications.');
            return 0;
        }
    }

    /** ================== MANUAL EMAIL TRIGGER (JSON) ================== **/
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
                    'message' => 'No participants found for this meeting. Please add participants first.',
                    'sentCount' => 0,
                ];
            }

            $emailService = new EmailService();
            $sentCount = $emailService->sendMeetingInvitations($meeting);

            if ($sentCount > 0) {
                $meeting->invitations_sent = true;
                $meeting->invitations_sent_at = date('Y-m-d H:i:s');
                $meeting->save(false, ['invitations_sent', 'invitations_sent_at']);

                return [
                    'success' => true,
                    'message' => "Invitations sent to {$sentCount} participant(s).",
                    'sentCount' => $sentCount,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to send invitations. Please check email configuration or participant emails.',
                'sentCount' => 0,
            ];

        } catch (\Exception $e) {
            Yii::error("Error sending invitations: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while sending invitations: ' . $e->getMessage(),
                'sentCount' => 0,
            ];
        }
    }

    /** ================== CALENDAR SYNC ================== **/
    public function actionSyncToCalendar($id)
    {
        $meeting = $this->findModel($id);

        if (Yii::$app->request->isPost) {
            $calendarType = Yii::$app->request->post('calendar_type', 'google');

            try {
                switch ($calendarType) {
                    case 'google':
                        return $this->redirect($this->generateGoogleCalendarUrl($meeting));
                    case 'outlook':
                        return $this->redirect($this->generateOutlookCalendarUrl($meeting));
                    case 'apple':
                        return $this->actionDownloadIcs($meeting->id);
                    default:
                        throw new \Exception('Unsupported calendar type.');
                }
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('error', 'Failed to sync meeting: ' . $e->getMessage());
                return $this->redirect(['view', 'id' => $id]);
            }
        }

        return $this->render('sync-to-calendar', ['meeting' => $meeting]);
    }

    /** ================== ICS DOWNLOAD ================== **/
    public function actionDownloadIcs($id)
    {
        $meeting = $this->findModel($id);
        $icsContent = $this->generateIcsContent($meeting);

        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'text/calendar; charset=utf-8');
        Yii::$app->response->headers->add('Content-Disposition', 'attachment; filename="meeting-' . $id . '.ics"');

        return $icsContent;
    }

    /** ================== CALENDAR HELPERS ================== **/
    private function generateGoogleCalendarUrl($meeting)
    {
        $params = [
            'action' => 'TEMPLATE',
            'text' => urlencode($meeting->title),
            'dates' => date('Ymd\THi00\Z', strtotime($meeting->start_time)) . '/' .
                       date('Ymd\THi00\Z', strtotime($meeting->end_time)),
            'details' => urlencode($meeting->description),
            'location' => urlencode($meeting->location),
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    private function generateOutlookCalendarUrl($meeting)
    {
        $params = [
            'rru' => 'addevent',
            'subject' => urlencode($meeting->title),
            'startdt' => date('Y-m-d\TH:i:s', strtotime($meeting->start_time)),
            'enddt' => date('Y-m-d\TH:i:s', strtotime($meeting->end_time)),
            'body' => urlencode($meeting->description),
            'location' => urlencode($meeting->location),
        ];

        return 'https://outlook.live.com/calendar/0/deeplink/compose?' . http_build_query($params);
    }

    private function generateIcsContent($meeting)
    {
        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//BoardPortal//Meetings//EN\r\n";
        $ics .= "BEGIN:VEVENT\r\n";
        $ics .= "UID:" . uniqid() . "@boardportal\r\n";
        $ics .= "SUMMARY:" . $this->escapeIcsText($meeting->title) . "\r\n";
        $ics .= "DESCRIPTION:" . $this->escapeIcsText($meeting->description) . "\r\n";
        $ics .= "LOCATION:" . $this->escapeIcsText($meeting->location) . "\r\n";
        $ics .= "DTSTART:" . gmdate('Ymd\THis\Z', strtotime($meeting->start_time)) . "\r\n";
        $ics .= "DTEND:" . gmdate('Ymd\THis\Z', strtotime($meeting->end_time)) . "\r\n";
        $ics .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
        $ics .= "END:VEVENT\r\n";
        $ics .= "END:VCALENDAR\r\n";

        return $ics;
    }

    private function escapeIcsText($text)
    {
        if (empty($text)) return '';
        $text = str_replace(["\r\n", "\n"], "\\n", $text);
        $text = str_replace([',', ';', '\\'], ['\,', '\;', '\\\\'], $text);
        return $text;
    }

    /** ================== FIND MODEL ================== **/
    protected function findModel($id)
    {
        $model = $this->getCompanyQuery(Meetings::class)
            ->andWhere(['id' => $id])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Meeting not found.');
        }

        return $model;
    }
    
}
