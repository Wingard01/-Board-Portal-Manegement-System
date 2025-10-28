<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\AttendanceReport;
use app\models\ResolutionsReport;
use app\models\PerformanceReport;

/**
 * ReportsController handles all report-related actions:
 * - Attendance
 * - Resolutions
 * - Performance
 */
class ReportsController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // only logged-in users
                    ],
                ],
            ],
        ];
    }

    /**
     * Reports Dashboard
     *
     * @param int|null $company_id
     * @return string
     */
    public function actionIndex($company_id = null)
    {
        $companyId = $company_id ?: Yii::$app->user->identity->company_id;

        return $this->render('index', [
            'companyId' => $companyId,
        ]);
    }

    /**
     * Attendance Report
     *
     * @param int|null $company_id
     * @return string
     */
    public function actionAttendance($company_id = null)
    {
        $model = new AttendanceReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;

        // Default to current month
        if (empty($model->start_date)) {
            $model->start_date = date('Y-m-01');
        }
        if (empty($model->end_date)) {
            $model->end_date = date('Y-m-t');
        }

        $dataProvider = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $dataProvider = $model->generateReport();
        }

        return $this->render('attendance', [
            'model'     => $model,
            'dataProvider' => $dataProvider,
            'companyId' => $model->company_id,
        ]);
    }

    /**
     * Resolutions Report
     *
     * @param int|null $company_id
     * @return string
     */
    public function actionResolutions($company_id = null)
    {
        $model = new ResolutionsReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;

        // Default date range
        if (empty($model->start_date)) {
            $model->start_date = date('Y-m-01', strtotime('-1 month'));
        }
        if (empty($model->end_date)) {
            $model->end_date = date('Y-m-t');
        }

        $reportData = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $reportData = $model->generateReport();
        }

        return $this->render('resolutions', [
            'model'        => $model,
            'dataProvider' => $reportData['dataProvider'] ?? null,
            'summary'      => $reportData['summary'] ?? null,
            'companyId'    => $model->company_id,
        ]);
    }

    /**
     * Performance Report
     *
     * @param int|null $company_id
     * @return string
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
            'model'        => $model,
            'dataProvider' => $dataProvider,
            'companyId'    => $model->company_id,
        ]);
    }
}
