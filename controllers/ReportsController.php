<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

use app\models\AttendanceReport;
use app\models\ResolutionsReport;
use app\models\PerformanceReport;
use app\models\Departments;
use app\models\DepartmentMembers;
use app\models\MeetingAttendance;
use app\models\Meetings;

class ReportsController extends Controller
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

    /**
     * Reports Dashboard
     */
    public function actionIndex($company_id = null)
    {
        $companyId = $company_id ?: Yii::$app->user->identity->company_id;

        return $this->render('index', [
            'companyId' => $companyId
        ]);
    }

    /**
     * Attendance Report / Meeting Attendance
     */
    public function actionAttendance($meeting_id = null, $company_id = null)
    {
        // Meeting attendance mode
        if ($meeting_id) {
            $meeting = Meetings::findOne($meeting_id);
            if (!$meeting) {
                throw new NotFoundHttpException("Meeting not found.");
            }

            // Fetch all departments with members for the meeting's company
            $departments = Departments::find()
                ->with(['members.user'])
                ->where(['company_id' => $meeting->company_id])
                ->all();

            // Handle POST: saving attendance
            if (Yii::$app->request->isPost) {
                $attendance = Yii::$app->request->post('attendance', []);
                foreach ($attendance as $userId) {
                    $exists = MeetingAttendance::find()
                        ->where(['meeting_id' => $meeting->id, 'user_id' => $userId])
                        ->exists();

                    if (!$exists) {
                        $record = new MeetingAttendance();
                        $record->meeting_id = $meeting->id;
                        $record->user_id = $userId;
                        $record->status = 'present';
                        $record->created_at = date('Y-m-d H:i:s');
                        $record->save();
                    }
                }

                Yii::$app->session->setFlash('success', 'Attendance saved successfully.');
                return $this->refresh();
            }

            return $this->render('attendance', [
                'meeting' => $meeting,
                'departments' => $departments,
            ]);
        }

        // General Attendance Report mode
        $model = new AttendanceReport();
        $dataProvider = null;

        // Default date range (current month)
        $model->start_date = $model->start_date ?: date('Y-m-01');
        $model->end_date = $model->end_date ?: date('Y-m-t');

        // Determine company ID
        $model->company_id = $company_id 
            ?: Yii::$app->request->get('company_id') 
            ?: Yii::$app->user->identity->company_id;

        // Generate report if filters are applied
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $dataProvider = method_exists($model, 'generateReport') 
                ? $model->generateReport() 
                : $model->getDataProvider();
        }

        return $this->render('attendance', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'companyId' => $model->company_id,
        ]);
    }

    /**
     * Resolutions Report
     */
    public function actionResolutions($company_id = null)
    {
        $model = new ResolutionsReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;

        $model->start_date = $model->start_date ?: date('Y-m-01', strtotime('-1 month'));
        $model->end_date = $model->end_date ?: date('Y-m-t');

        $reportData = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $reportData = $model->generateReport();
        }

        return $this->render('resolutions', [
            'model' => $model,
            'dataProvider' => $reportData['dataProvider'] ?? null,
            'summary' => $reportData['summary'] ?? null,
            'companyId' => $model->company_id,
        ]);
    }

    /**
     * Performance Report
     */
    public function actionPerformance($company_id = null)
    {
        $model = new PerformanceReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;
        $model->year = date('Y');

        $dataProvider = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $dataProvider = $model->generateReport();
        }

        return $this->render('performance', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'companyId' => $model->company_id,
        ]);
    }
}
