<?php
// controllers/SiteController.php
namespace app\controllers;

use app\models\Company;
use Yii;
use yii\web\Controller;
use app\models\Meetings;
use app\models\Documents;
use app\models\ActionItems;
use app\models\Resolutions;
use app\models\LoginForm;  

class SiteController extends Controller
{
  public function actionIndex()
{
    $model = new LoginForm();

    if ($model->load(Yii::$app->request->post()) && $model->login()) {
        return $this->goHome(); // or redirect to dashboard
    }

    return $this->render('index', [
        'model' => $model,
    ]);
}
    public function actionDashboard()
    {
        $user = Yii::$app->user->identity;
        
        // Fetch real data from database
        $upcomingMeetings = Meetings::find()
            ->where(['>=', 'start_time', date('Y-m-d H:i:s')])
            ->andWhere(['status' => 'scheduled'])
            ->orderBy(['start_time' => SORT_ASC])
            ->limit(4)
            ->all();

        $pendingActions = ActionItems::find()
            ->where(['status' => 'pending'])
            ->orderBy(['due_date' => SORT_ASC])
            ->limit(4)
            ->all();

        $recentDocuments = Documents::find()
            ->with(['meeting'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(4)
            ->all();

        // Calculate stats
        $meetingStats = [
            'total' => Meetings::find()->count(),
            'monthly' => Meetings::find()
                ->where(['>=', 'start_time', date('Y-m-01')])
                ->count()
        ];

        // FIXED: Remove priority reference since column doesn't exist
        $resolutionStats = [
            'pending' => Resolutions::find()->where(['status' => 'pending'])->count(),
            'urgent' => 0, // Set to 0 or remove this stat since we don't have priority
            'approved' => Resolutions::find()->where(['status' => 'approved'])->count(),
            'rejected' => Resolutions::find()->where(['status' => 'rejected'])->count(),
        ];

        $taskStats = [
            'active' => ActionItems::find()->where(['status' => 'pending'])->count(),
            'completion_rate' => $this->calculateCompletionRate(),
        ];

        return $this->render('dashboard', [
            'upcomingMeetings' => $upcomingMeetings,
            'pendingActions' => $pendingActions,
            'recentDocuments' => $recentDocuments,
            'meetingStats' => $meetingStats,
            'resolutionStats' => $resolutionStats,
            'taskStats' => $taskStats,
            'meetings' => $upcomingMeetings, // For calendar widget
        ]);
    }

    private function calculateCompletionRate()
    {
        $totalTasks = ActionItems::find()->count();
        $completedTasks = ActionItems::find()->where(['status' => 'completed'])->count();
        
        return $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    }
}