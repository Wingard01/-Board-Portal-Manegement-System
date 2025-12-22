<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\widgets\ActiveForm;

// Models
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use app\models\PasswordResetRequestForm;
use app\models\ResetPasswordForm;
use app\models\ActionItems;
use app\models\Boards;
use app\models\Departments;
use app\models\Company;
use app\models\Meetings;
use app\models\Documents;
use app\models\Resolutions;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'dashboard'],
                'rules' => [
                    [
                        'actions' => ['logout', 'dashboard'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
                'denyCallback' => fn() => $this->redirect(['site/index']),
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['logout' => ['post']],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => ['class' => 'yii\web\ErrorAction'],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }
    
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;

        if (!$user) {
            $this->layout = 'mainlog';
            $model = new LoginForm();

            if ($model->load(Yii::$app->request->post()) && $model->login()) {
                $user = Yii::$app->user->identity;

                $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);

                if (empty($dashboards)) {
                    Yii::$app->user->logout();
                    Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
                    return $this->refresh();
                }

                $priority = ['superadmin', 'company'];
                foreach ($priority as $type) {
                    foreach ($dashboards as $dash) {
                        if ($dash['type'] === $type) {
                            return $this->redirect($dash['dashboard']);
                        }
                    }
                }

                return $this->redirect($dashboards[0]['dashboard']);
            }

            $model->password = '';
            return $this->render('index', ['model' => $model]);
        }

        $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);

        if (empty($dashboards)) {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
            return $this->render('no-access');
        }

        $priority = ['superadmin', 'company'];
        foreach ($priority as $type) {
            foreach ($dashboards as $dash) {
                if ($dash['type'] === $type) {
                    return $this->redirect($dash['dashboard']);
                }
            }
        }

        return $this->redirect($dashboards[0]['dashboard']);
    }

    public function actionDashboard()
    {
        $user = Yii::$app->user->identity;
        $companyId = Yii::$app->session->get('company_id') ?? $user->company_id;
        $currentDate = date('Y-m-d H:i:s');
        
        // Check if user has a method isGroupCeo, otherwise use role check
        $isGroupCeo = method_exists($user, 'isGroupCeo') ? $user->isGroupCeo() : ($user->role_id == 1);
        
        // Boards data
        if ($isGroupCeo && !$companyId) {
            $boards = Boards::find()->all();
        } else {
            $boards = Boards::find()->where(['company_id' => $companyId])->all();
        }

        // Departments data
        if ($isGroupCeo && !$companyId) {
            $departments = Departments::find()->all();
        } else {
            $departments = Departments::find()->where(['company_id' => $companyId])->all();
        }

        // Meeting statistics
        $meetingQuery = Meetings::find();
        if ($companyId) {
            $meetingQuery->where(['company_id' => $companyId]);
        }
        
        $meetingStats = [
            'total' => $meetingQuery->count(),
            'monthly' => $meetingQuery
                ->where(['>=', 'start_time', date('Y-m-01 00:00:00')])
                ->andWhere(['<=', 'start_time', date('Y-m-t 23:59:59')])
                ->count(),
        ];

        // Resolution statistics
        $resolutionQuery = Resolutions::find();
        if ($companyId) {
            $resolutionQuery->where(['company_id' => $companyId]);
        }
        
        $resolutionStats = [
            'proposed' => $resolutionQuery->where(['status' => 'proposed'])->count(),
            'approved' => $resolutionQuery->where(['status' => 'approved'])->count(),
            'rejected' => $resolutionQuery->where(['status' => 'rejected'])->count(),
            'urgent' => $resolutionQuery->where(['priority' => 'HIGH'])->orWhere(['priority' => 'Urgent'])->count(),
        ];

        // Task statistics
        $taskQuery = ActionItems::find();
        if ($companyId) {
            $taskQuery->where(['company_id' => $companyId]);
        }
        
        $totalTasks = $taskQuery->count();
        $completedTasks = $taskQuery->where(['status' => 'completed'])->count();
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
        
        $taskStats = [
            'active' => $taskQuery->where(['!=', 'status', 'completed'])->count(),
            'completion_rate' => $completionRate,
        ];

        // Committee Statistics (using Boards)
        $activeBoardsCount = 0;
        foreach ($boards as $board) {
            if ($board->status == 'active' || $board->status == 1) {
                $activeBoardsCount++;
            }
        }
        
        $committeeStats = [
            'total' => count($boards),
            'active' => $activeBoardsCount,
        ];
        

        // Department Statistics
       $departmentStats = [
    'total' => Departments::find()
        ->where($companyId ? ['company_id' => $companyId] : [])
        ->count(),
      ];
        
        // Upcoming Meetings (next 7 days)
        $upcomingMeetingsQuery = Meetings::find()
            ->where(['>=', 'start_time', $currentDate])
            ->andWhere(['<=', 'start_time', date('Y-m-d H:i:s', strtotime('+7 days'))]);
            
        if ($companyId) {
            $upcomingMeetingsQuery->andWhere(['company_id' => $companyId]);
        }
        
        $upcomingMeetings = $upcomingMeetingsQuery
            ->orderBy(['start_time' => SORT_ASC])
            ->limit(5)
            ->all();
        
        // All meetings for calendar
        $meetingsQuery = Meetings::find()
            ->where(['>=', 'start_time', $currentDate]);
            
        if ($companyId) {
            $meetingsQuery->andWhere(['company_id' => $companyId]);
        }
        
        $meetings = $meetingsQuery
            ->orderBy(['start_time' => SORT_ASC])
            ->limit(10)
            ->all();
        
        // Pending Actions
        $pendingActionsQuery = ActionItems::find()
            ->where(['!=', 'status', 'completed']);
            
        if ($companyId) {
            $pendingActionsQuery->andWhere(['company_id' => $companyId]);
        }
        
     $pendingActions = $pendingActionsQuery
    ->orderBy([
        new \yii\db\Expression("CASE WHEN priority = 'HIGH' THEN 1 WHEN priority = 'MEDIUM' THEN 2 ELSE 3 END"),
        'due_date' => SORT_ASC
    ])
    ->limit(5)
    ->all();
        // Recent Documents
        $recentDocumentsQuery = Documents::find();
            
        if ($companyId) {
            $recentDocumentsQuery->where(['company_id' => $companyId]);
        }
        
        $recentDocuments = $recentDocumentsQuery
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(5)
            ->all();
        
        // Board Performance
        $boardsPerformance = [];
        
        foreach ($boards as $board) {
            $boardTasks = ActionItems::find()
                ->where(['board_id' => $board->id])
                ->all();
            
            $totalBoardTasks = count($boardTasks);
            $completedBoardTasks = 0;
            
            foreach ($boardTasks as $task) {
                if ($task->status == 'completed') {
                    $completedBoardTasks++;
                }
            }
            
            $completionRate = $totalBoardTasks > 0 
                ? round(($completedBoardTasks / $totalBoardTasks) * 100)
                : 0;
            
            $boardsPerformance[] = (object)[
                'name' => $board->name,
                'completion_rate' => $completionRate
            ];
        }
        
        usort($boardsPerformance, function($a, $b) {
            return $b->completion_rate <=> $a->completion_rate;
        });

        return $this->render('dashboard', [
            'boards' => $boards,
            'departments' => $departments,
            'meetingStats' => $meetingStats,
            'resolutionStats' => $resolutionStats,
            'taskStats' => $taskStats,
            'committeeStats' => $committeeStats,
            'departmentStats' => $departmentStats,
            'upcomingMeetings' => $upcomingMeetings,
            'meetings' => $meetings,
            'pendingActions' => $pendingActions,
            'recentDocuments' => $recentDocuments,
            'committeePerformance' => $boardsPerformance,
            'companyId' => $companyId,
            'userRole' => $user->role_name ?? 'User',
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        Yii::$app->session->destroy();
        return $this->redirect(['site/index']);
    }

    public function actionLogin()
    {
        return $this->redirect(['site/index']);
    }

    public function actionSelectCompany()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/index']);
        }

        $user = Yii::$app->user->identity;

        if ($user->company_id) {
            Yii::$app->session->set('company_id', $user->company_id);
            return $this->redirect(['company/dashboard', 'id' => $user->company_id]);
        }

        Yii::$app->session->setFlash('error', 'No company assigned to your account.');
        return $this->redirect(['site/index']);
    }

    public function actionContact()
    {
        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        $this->layout = 'mainlog';

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            } else {
                Yii::$app->session->setFlash('error', 'Unable to send reset email.');
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }
    
    public function actionResetPassword($token)
    {
        try {
            $model = new \app\models\ResetPasswordForm($token);
            $this->layout = 'mainlog';
        } catch (\InvalidArgumentException $e) {
            throw new \yii\web\BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Your password has been successfully reset.');
                return $this->redirect(['site/login']);
            } else {
                Yii::$app->session->setFlash('error', 'Unable to save the new password. Please try again.');
            }
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    public function actionCheckSuperAdmin($username)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $user = User::findByUsername($username);
        return ['isSuperAdmin' => $user && $user->role_id == 1];
    }
    
}