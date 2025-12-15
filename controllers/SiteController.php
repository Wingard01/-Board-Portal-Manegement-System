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

class SiteController extends CompanyBaseController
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

        // ==============================
        // 1. GUEST: Show login
        // ==============================
        if (!$user) {
            $this->layout = 'mainlog';
            $model = new LoginForm();

            if ($model->load(Yii::$app->request->post())) {
                if ($model->login()) {
                    $user = Yii::$app->user->identity;
                    
                    // AUDIT LOG: Successful login
                    $this->logAction(
                        \app\models\AuditLog::ACTION_LOGIN,
                        \app\models\AuditLog::ENTITY_USER,
                        $user->id,
                        $user->username,
                        null,
                        null,
                        null,
                        \app\models\AuditLog::STATUS_SUCCESS
                    );

                    // Fetch dashboards
                    $dashboards = \app\components\UserAccessHelper::getAccessibleDashboards($user->id);

                    if (empty($dashboards)) {
                        // AUDIT LOG: Login succeeded but no dashboards
                        $this->logFailedAction(
                            \app\models\AuditLog::ACTION_LOGIN,
                            \app\models\AuditLog::ENTITY_USER,
                            $user->id,
                            $user->username,
                            'Login succeeded but no accessible dashboards'
                        );
                        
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
                } else {
                    // AUDIT LOG: Failed login attempt
                    $this->logFailedAction(
                        \app\models\AuditLog::ACTION_LOGIN,
                        \app\models\AuditLog::ENTITY_USER,
                        null,
                        $model->username ?? 'unknown',
                        'Invalid credentials'
                    );
                }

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
            // AUDIT LOG: No dashboards for logged-in user
            $this->logFailedAction(
                \app\models\AuditLog::ACTION_VIEW,
                \app\models\AuditLog::ENTITY_DASHBOARD,
                null,
                'Dashboard Access',
                'No accessible dashboards for logged-in user'
            );
            
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'You do not have access to any dashboard.');
            return $this->render('no-access');
        }

        // AUDIT LOG: Dashboard access
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_DASHBOARD,
            null,
            'Main Dashboard'
        );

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
    public function actionDashboard()
    {
        $user = Yii::$app->user->identity;
        $companyId = Yii::$app->session->get('company_id') ?? $user->company_id;

        // AUDIT LOG: Dashboard view
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_DASHBOARD,
            $companyId,
            'Company Dashboard'
        );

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
        $user = Yii::$app->user->identity;
        
        // AUDIT LOG: Logout action
        if ($user) {
            $this->logAction(
                \app\models\AuditLog::ACTION_LOGOUT,
                \app\models\AuditLog::ENTITY_USER,
                $user->id,
                $user->username,
                null,
                null,
                null,
                \app\models\AuditLog::STATUS_SUCCESS
            );
        }
        
        Yii::$app->user->logout();
        Yii::$app->session->destroy();
        return $this->redirect(['site/index']);
    }

    public function actionLogin()
    {
        // AUDIT LOG: Direct login page access
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_USER,
            null,
            'Login Page'
        );
        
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
            
            // AUDIT LOG: Company selection
            $this->logAction(
                \app\models\AuditLog::ACTION_VIEW,
                \app\models\AuditLog::ENTITY_COMPANY,
                $user->company_id,
                'Company ' . $user->company_id
            );
            
            return $this->redirect(['company/dashboard', 'id' => $user->company_id]);
        }

        // AUDIT LOG: Failed company selection
        $this->logFailedAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_COMPANY,
            null,
            'Company Selection',
            'No company assigned to account'
        );
        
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
            // AUDIT LOG: Contact form submitted
            $this->logAction(
                \app\models\AuditLog::ACTION_SUBMIT,
                \app\models\AuditLog::ENTITY_CONTACT,
                null,
                'Contact Form'
            );
            
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    public function actionAbout()
    {
        // AUDIT LOG: About page viewed
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_PAGE,
            null,
            'About Page'
        );
        
        return $this->render('about');
    }

    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        $this->layout = 'mainlog';

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                // AUDIT LOG: Password reset requested
                $this->logAction(
                    \app\models\AuditLog::ACTION_SUBMIT,
                    \app\models\AuditLog::ENTITY_USER,
                    null,
                    'Password Reset Request - ' . $model->email
                );
                
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            } else {
                // AUDIT LOG: Password reset request failed
                $this->logFailedAction(
                    \app\models\AuditLog::ACTION_SUBMIT,
                    \app\models\AuditLog::ENTITY_USER,
                    null,
                    'Password Reset Request - ' . $model->email,
                    'Unable to send reset email'
                );
                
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
                // AUDIT LOG: Password reset successful
                $user = $model->getUser();
                $this->logAction(
                    \app\models\AuditLog::ACTION_UPDATE,
                    \app\models\AuditLog::ENTITY_USER,
                    $user->id ?? null,
                    $user->username ?? 'Unknown',
                    null,
                    null,
                    ['password' => ['old' => 'reset_token', 'new' => 'new_password']],
                    \app\models\AuditLog::STATUS_SUCCESS
                );
                
                Yii::$app->session->setFlash('success', 'Your password has been successfully reset.');
                return $this->redirect(['site/login']);
            } else {
                // AUDIT LOG: Password reset failed
                $this->logFailedAction(
                    \app\models\AuditLog::ACTION_UPDATE,
                    \app\models\AuditLog::ENTITY_USER,
                    null,
                    'Password Reset',
                    'Unable to save the new password'
                );
                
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
        
        // AUDIT LOG: Super admin check
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_USER,
            $user->id ?? null,
            'Super Admin Check - ' . $username
        );
        
        return ['isSuperAdmin' => $user && $user->role_id == 1];
    }
    
    /**
     * Add ENTITY_CONTACT and ENTITY_PAGE constants to your AuditLog model if not present
     * Or use these alternative entity types:
     * - For contact form: 'contact_form' or use ENTITY_SETTINGS
     * - For about page: 'page' or use ENTITY_DASHBOARD
     */
}
