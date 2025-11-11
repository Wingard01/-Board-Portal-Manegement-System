<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\widgets\ActiveForm;
use app\components\UserAccessHelper;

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
    /* ---------------------------
     * 1. Access & Verb Behaviors
     * --------------------------- */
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
                        'roles' => ['@'], // only logged-in users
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

    /* ---------------------------
     * 2. Built-in Actions
     * --------------------------- */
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

    /* ---------------------------
     * 3. Login Page (Index)
     * --------------------------- */
    // public function actionIndex()
    // {
    //     $this->layout = 'mainlog';
    //     $model = new LoginForm();

    //     // Already logged in → redirect appropriately
    //     if (!Yii::$app->user->isGuest) {
    //         $user = Yii::$app->user->identity;
    //         return Yii::$app->user->can('superadmin')
    //             ? $this->redirect(['site/dashboard'])
    //             : $this->redirect(['company/dashboard', 'id' => $user->company_id]);
    //     }

    //     // Handle form submission
    //     if ($model->load(Yii::$app->request->post()) && $model->login()) {
    //         $user = Yii::$app->user->identity;

    //         // Store company in session
    //         if ($user->company_id) {
    //             Yii::$app->session->set('company_id', $user->company_id);
    //         }

    //         // Redirect based on role
    //         return Yii::$app->user->can('superadmin')
    //             ? $this->redirect(['site/dashboard'])
    //             : $this->redirect(['company/dashboard', 'id' => $user->company_id]);
    //     }

    //     $model->password = ''; // security
    //     return $this->render('index', ['model' => $model]);
    // }
   
   
   
    public function actionIndex()
    {
        $this->layout = 'mainlog'; // use your custom login layout
        $model = new LoginForm();
    
        // If already logged in → go to dashboard selection
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            $dashboards = UserAccessHelper::getAccessibleDashboards($user->id);
    
            if (empty($dashboards)) {
                Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
                return $this->render('no-access');
            }
    
            if (count($dashboards) === 1) {
                return $this->redirect($dashboards[0]['dashboard']);
            }
    
            return $this->render('select-dashboard', ['dashboards' => $dashboards]);
        }
    
        // Handle form submission
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;
            $dashboards = UserAccessHelper::getAccessibleDashboards($user->id);
    
            if (empty($dashboards)) {
                Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
                Yii::$app->user->logout();
                return $this->render('no-access');
            }
    
            if (count($dashboards) === 1) {
                // One dashboard only → redirect directly
                return $this->redirect($dashboards[0]['dashboard']);
            }
    
            // Multiple dashboards → show selection page
            return $this->render('select-dashboard', ['dashboards' => $dashboards]);
        }
    
        // Reset password field for safety and render login form
        $model->password = '';
        return $this->render('index', ['model' => $model]);
    }
    
   
    

// NEW METHOD
// private function redirectAfterLogin($user)
// {
//     // Superadmin → main dashboard
//     if (Yii::$app->user->can('superadmin')) {
//         return $this->redirect(['site/dashboard']);
//     }

//     // Check for board memberships
//     $groupBoards = \app\models\BoardMembers::find()
//         ->joinWith('board')
//         ->where(['board_members.user_id' => $user->id])
//         ->andWhere(['IS NOT', 'boards.group_id', null])
//         ->all();

//     $companyBoards = \app\models\BoardMembers::find()
//         ->joinWith('board')
//         ->where(['board_members.user_id' => $user->id])
//         ->andWhere(['IS NOT', 'boards.company_id', null])
//         ->all();

//     // Logic
//     if ($groupBoards && !$companyBoards) {
//         // Group-only board member
//         $groupId = $groupBoards[0]->board->group_id;
//         return $this->redirect(['group/dashboard', 'group_id' => $groupId]);
//     } elseif (!$groupBoards && $companyBoards) {
//         // Company-only board member
//         $companyId = $companyBoards[0]->board->company_id;
//         Yii::$app->session->set('company_id', $companyId);
//         return $this->redirect(['company/dashboard', 'id' => $companyId]);
//     } elseif ($groupBoards && $companyBoards) {
//         // Belongs to both → show selection screen
//         return $this->redirect(['site/select-board']);
//     } else {
//         // Default fallback
//         return $this->redirect(['site/dashboard']);
//     }
// }



//     public function actionLogin()
// {
//     if (!Yii::$app->user->isGuest) {
//         return $this->goHome();
//     }

//     $model = new LoginForm();
    
//     if ($model->load(Yii::$app->request->post()) && $model->login()) {
//         return $this->goBack();
//     }

//     $model->password = '';
//     return $this->render('login', [
//         'model' => $model,
//     ]);
// }



private function afterLogin($user)
{
    $dashboards = UserAccessHelper::getAccessibleDashboards($user->id);

    if (count($dashboards) === 1) {
        // Only one available — redirect automatically
        return $this->redirect($dashboards[0]['dashboard']);
    }

    // Multiple destinations — let the user pick
    return $this->render('select-dashboard', [
        'dashboards' => $dashboards,
    ]);
}


public function actionLogin()
    {
        // Redirect if already logged in
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['index']);
        }

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            // Login successful
            $user = Yii::$app->user->identity;
            return $this->afterLogin($user);
        }

        // Render login form
        return $this->render('login', [
            'model' => $model,
        ]);
    }


    /* ---------------------------
     * 4. Dashboard (Main after login)
     * --------------------------- */
   /* ---------------------------
 * 4. Dashboard
 * --------------------------- */
public function actionDashboard()
{
    $user = Yii::$app->user->identity;
    $companyId = Yii::$app->session->get('company_id') ?? $user->company_id;

    // Data fetching based on role
    if ($user->isGroupCeo()) {
        $boards = $companyId
            ? Boards::find()->where(['company_id' => $companyId])->all()
            : Boards::find()->all();

        $departments = $companyId
            ? Departments::find()->where(['company_id' => $companyId])->all()
            : Departments::find()->all();

        $actionItems = $companyId
            ? ActionItems::find()->where(['company_id' => $companyId])->all()
            : ActionItems::find()->all();
    } else {
        $boards = Boards::find()->where(['company_id' => $companyId])->all();
        $departments = Departments::find()->where(['company_id' => $companyId])->all();
        $actionItems = ActionItems::find()->where(['company_id' => $companyId])->all();
    }

    // Meeting statistics
    $meetingStats = [
        'total' => Meetings::find()->count(),
        'monthly' => Meetings::find()
            ->where(['>=', 'start_time', date('Y-m-01')])
            ->count(),
    ];

    // Resolution statistics
    $resolutionStats = [
        'pending' => Resolutions::find()->where(['status' => 'pending'])->count(),
        'approved' => Resolutions::find()->where(['status' => 'approved'])->count(),
        'rejected' => Resolutions::find()->where(['status' => 'rejected'])->count(),
        'urgent' => Resolutions::find()->where(['priority' => 'HIGH'])->count() ?? 0, // Safe urgent key
    ];

    // Task statistics
    $taskStats = [
        'active' => ActionItems::find()->where(['status' => 'pending'])->count(),
        'completion_rate' => $this->calculateCompletionRate(),
    ];

    return $this->render('dashboard', [
        'boards' => $boards,
        'departments' => $departments,
        'actionItems' => $actionItems,
        'meetingStats' => $meetingStats,
        'resolutionStats' => $resolutionStats,
        'taskStats' => $taskStats,
        'companyId' => $companyId,
        'userRole' => $user->role_name,
    ]);
}

/* ---------------------------
 * 5. Logout
 * --------------------------- */
public function actionLogout()
{
    Yii::$app->user->logout();
    Yii::$app->session->destroy();
    return $this->redirect(['site/index']);
}

/* ---------------------------
 * 6. Company Selection
 * --------------------------- */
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


    /* ---------------------------
     * 7. Contact & About
     * --------------------------- */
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

    /* ---------------------------
     * 8. Password Reset Flow
     * --------------------------- */
    public function actionRequestPasswordReset()
    {
        $this->layout = 'mainlog';
        $model = new PasswordResetRequestForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for reset instructions.');
                return $this->redirect(['site/reset-password']);
            }
            Yii::$app->session->setFlash('error', 'Unable to send reset email.');
        }

        return $this->render('requestPasswordResetToken', ['model' => $model]);
    }

    public function actionResetPassword($token = null)
    {
        $this->layout = 'mainlog';

        try {
            $model = new ResetPasswordForm($token);
        } catch (\InvalidArgumentException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['site/request-password-reset']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'Password successfully reset. You can now login.');
            return $this->redirect(['site/login']);
        }

        return $this->render('resetPassword', ['model' => $model]);
    }

    /* ---------------------------
     * 9. Utility Functions
     * --------------------------- */
    private function calculateCompletionRate(): int
    {
        $total = ActionItems::find()->count();
        $done = ActionItems::find()->where(['status' => 'completed'])->count();
        return $total > 0 ? round(($done / $total) * 100) : 0;
    }

    public function actionCheckSuperAdmin($username)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $user = User::findByUsername($username);
        return ['isSuperAdmin' => $user && $user->role_id == 1];
    }
}
