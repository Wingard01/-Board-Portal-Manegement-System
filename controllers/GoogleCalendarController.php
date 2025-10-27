<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Meetings;

class GoogleCalendarController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /* ======================= AUTHENTICATION ======================= */

    /**
     * Start Google Calendar authentication
     */
    public function actionAuth()
    {
        try {
            if (!Yii::$app->has('googleCalendar')) {
                throw new \Exception('Google Calendar component not configured.');
            }

            $authUrl = Yii::$app->googleCalendar->getAuthUrl();
            Yii::info('Redirecting to Google OAuth: ' . $authUrl);
            return $this->redirect($authUrl);

        } catch (\Exception $e) {
            Yii::error('Google Calendar auth failed: ' . $e->getMessage());
            Yii::$app->session->setFlash('error',
                'Failed to initialize Google Calendar authentication: ' . $e->getMessage() .
                '<br>Please check your configuration.'
            );
            return $this->redirect(['/meetings/index']);
        }
    }

    /**
     * Handle Google OAuth callback
     */
    public function actionCallback()
    {
        $code = Yii::$app->request->get('code');
        $error = Yii::$app->request->get('error');

        Yii::info('Google OAuth callback received. Code: ' . ($code ? 'YES' : 'NO') . ', Error: ' . ($error ?: 'NONE'));

        if ($error) {
            Yii::error('Google OAuth error: ' . $error);
            Yii::$app->session->setFlash('error', 'Google Calendar authentication failed: ' . $error);
            return $this->redirect(['/meetings/index']);
        }

        if (!$code) {
            Yii::$app->session->setFlash('error', 'No authorization code received from Google.');
            return $this->redirect(['/meetings/index']);
        }

        try {
            Yii::$app->googleCalendar->authenticate($code);
            Yii::$app->session->setFlash('success',
                '✅ Google Calendar connected successfully! You can now sync meetings.'
            );
            Yii::info('Google Calendar authentication successful');
        } catch (\Exception $e) {
            Yii::error('Google Calendar authentication failed: ' . $e->getMessage());
            Yii::$app->session->setFlash('error',
                '❌ Failed to connect Google Calendar: ' . $e->getMessage() .
                '<br>Please check your credentials and try again.'
            );
        }

        return $this->redirect(['/meetings/index']);
    }

    /**
     * Alternative connect handler (optional)
     */
    public function actionConnect()
    {
        $code = Yii::$app->request->get('code');
        $error = Yii::$app->request->get('error');

        if ($error) {
            Yii::$app->session->setFlash('error', 'Google Calendar authentication failed: ' . $error);
            return $this->redirect(['/meetings/index']);
        }

        if ($code) {
            try {
                Yii::$app->googleCalendar->authenticate($code);
                Yii::$app->session->setFlash('success', 'Google Calendar connected successfully!');
                return $this->redirect(['/meetings/index']);
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('error', 'Failed to connect Google Calendar: ' . $e->getMessage());
                return $this->redirect(['/meetings/index']);
            }
        }

        Yii::$app->session->setFlash('error', 'No authorization code received.');
        return $this->redirect(['/meetings/index']);
    }

    /**
     * Check Google Calendar authentication status
     */
    public function actionStatus()
    {
        $isAuthenticated = Yii::$app->googleCalendar->isAuthenticated();
        return $this->asJson(['authenticated' => $isAuthenticated]);
    }

    /* ======================= EVENTS ======================= */

    /**
     * Display Google Calendar events and system meetings
     */
    public function actionEvents()
    {
        $isAuthenticated = Yii::$app->googleCalendar->isAuthenticated();
        $calendarEvents = [];
        $systemMeetings = [];
        $totalMeetings = 0;
        $syncedMeetings = 0;
        $notSyncedMeetings = 0;

        try {
            // Get system meetings
            $systemMeetings = Meetings::find()
                ->orderBy(['start_time' => SORT_DESC])
                ->limit(50)
                ->all();

            $totalMeetings = count($systemMeetings);
            $syncedMeetings = Meetings::find()
                ->where(['not', ['google_calendar_event_id' => null]])
                ->andWhere(['!=', 'google_calendar_event_id', ''])
                ->count();

            $notSyncedMeetings = $totalMeetings - $syncedMeetings;

            // Get Google Calendar events if authenticated
            if ($isAuthenticated) {
                $calendarService = Yii::$app->googleCalendar->getCalendarService();
                $optParams = [
                    'maxResults' => 20,
                    'orderBy' => 'startTime',
                    'singleEvents' => true,
                    'timeMin' => date('c'),
                    'timeMax' => date('c', strtotime('+30 days')),
                ];
                $events = $calendarService->events->listEvents('primary', $optParams);
                $calendarEvents = $events->getItems();
            }
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', 'Error loading calendar events: ' . $e->getMessage());
        }

        return $this->render('events', [
            'isAuthenticated' => $isAuthenticated,
            'calendarEvents' => $calendarEvents,
            'systemMeetings' => $systemMeetings,
            'totalMeetings' => $totalMeetings,
            'syncedMeetings' => $syncedMeetings,
            'notSyncedMeetings' => $notSyncedMeetings,
        ]);
    }
}
