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


    // public function actionIndex()
    // {
    //     $user = Yii::$app->user->identity;
    
    //     // Guest: show login form
    //     if (!$user) {
    //         $this->layout = 'mainlog';
    //         $model = new LoginForm();
    
    //         if ($model->load(Yii::$app->request->post()) && $model->login()) {
    //             $user = Yii::$app->user->identity;
    
    //             // Redirect based on accessible dashboards
    //             $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);
    //             if (empty($dashboards)) {
    //                 Yii::$app->user->logout();
    //                 Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
    //                 return $this->refresh();
    //             }
    
    //             $priority = ['superadmin', 'group', 'company', 'branch'];
    //             foreach ($priority as $type) {
    //                 foreach ($dashboards as $dash) {
    //                     if ($dash['type'] === $type) {
    //                         return $this->redirect($dash['dashboard']);
    //                     }
    //                 }
    //             }
    
    //             // fallback
    //             return $this->redirect($dashboards[0]['dashboard']);
    //         }
    
    //         $model->password = '';
    //         return $this->render('index', ['model' => $model]);
    //     }
    
    //     // Logged-in user: redirect directly
    //     $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);
    //     if (empty($dashboards)) {
    //         Yii::$app->user->logout();
    //         Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
    //         return $this->render('no-access');
    //     }
    
    //     $priority = ['superadmin', 'group', 'company', 'branch'];
    //     foreach ($priority as $type) {
    //         foreach ($dashboards as $dash) {
    //             if ($dash['type'] === $type) {
    //                 return $this->redirect($dash['dashboard']);
    //             }
    //         }
    //     }
    
    //     return $this->redirect($dashboards[0]['dashboard']);
    // }
    
    
    public function actionIndex()
{
    $user = Yii::$app->user->identity;

    // ==============================
    // 1. GUEST: Show login
    // ==============================
    if (!$user) {
        $this->layout = 'mainlog';
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;

            // Fetch dashboards
            $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);

            if (empty($dashboards)) {
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
                return $this->refresh();
            }

            // Redirect by priority
            $priority = ['superadmin', 'company'];
            foreach ($priority as $type) {
                foreach ($dashboards as $dash) {
                    if ($dash['type'] === $type) {
                        return $this->redirect($dash['dashboard']);
                    }
                }
            }

            // fallback
            return $this->redirect($dashboards[0]['dashboard']);
        }

        $model->password = '';
        return $this->render('index', ['model' => $model]);
    }

    // ==============================
    // 2. LOGGED-IN USER
    // ==============================
    $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);

    if (empty($dashboards)) {
        Yii::$app->user->logout();
        Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
        return $this->render('no-access');
    }

    // Redirect by priority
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

    public function actionTestCompanies()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/index']);
        }
    
        $user = Yii::$app->user->identity;
    
        $companies = $user->companies; // should return an array of Company models
    
        echo "<pre>";
        print_r($companies);
        echo "</pre>";
        exit;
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


public function actionLogin()
{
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
        // Pass the token directly to the form constructor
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