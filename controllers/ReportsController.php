<?php
// controllers/ReportsController.php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\data\ArrayDataProvider;
use app\models\AttendanceReport;
use app\models\Company;
use app\models\PerformanceReport;

class ReportsController extends Controller
{
    public function actionPerformance()
{
    $model = new PerformanceReport();
    $dataProvider = null;

    if ($model->load(Yii::$app->request->get()) && $model->validate()) {
        $reportData = $model->generateReport();

        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $reportData,
            'pagination' => ['pageSize' => 20],
            'sort' => ['attributes' => ['employee_name', 'score', 'department']],
        ]);
    }

    return $this->render('performance', [
        'model' => $model,
        'dataProvider' => $dataProvider,
    ]);
}

    public function actionAttendance()
    {
        $model = new AttendanceReport();
        $dataProvider = null;

        // Set default date range (current month)
        if (empty(Yii::$app->request->get('AttendanceReport')['start_date'])) {
            $model->start_date = date('Y-m-01'); // First day of current month
            $model->end_date = date('Y-m-t'); // Last day of current month
        }

        // Load company_id from GET parameters
        $model->company_id = Yii::$app->request->get('company_id') ?? Yii::$app->user->identity->company_id;

        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $reportData = $model->generateReport();
            
            $dataProvider = new ArrayDataProvider([
                'allModels' => $reportData,
                'pagination' => [
                    'pageSize' => 20,
                ],
                'sort' => [
                    'attributes' => ['employee_name', 'department', 'attendance_rate'],
                ],
            ]);
        }

        return $this->render('attendance', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Export attendance report to Excel
     */
    public function actionExportAttendance()
    {
        $model = new AttendanceReport();
        
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $reportData = $model->generateReport();
            
            // You can implement Excel export here using PhpSpreadsheet
            // For now, let's return JSON for testing
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return $reportData;
        }
        
        return $this->redirect(['attendance']);
    }
}