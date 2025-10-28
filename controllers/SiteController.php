<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\widgets\ActiveForm;

use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use app\models\PasswordResetRequestForm;
use app\models\ResetPasswordForm;
use app\models\ActionItems;
use app\models\Boards;
use app\models\Departments;
use app\models\Company;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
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
                        'roles' => ['@'], // logged-in users only
                    ],
                ],
                'denyCallback' => function () {
                    return $this->redirect(['site/index']);
                },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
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

    /**
     * Login Page (Default)
     */
    public function actionIndex()
    {
        $this->layout = 'mainlog';
        $model = new LoginForm();

        // Redirect if already logged in
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            if (Yii::$app->user->can('superadmin')) {
                return $this->redirect(['site/dashboard']);
            }
            return $this->redirect(['company/dashboard', 'id' => $user->company_id]);
        }

        // Handle login form submission
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;

            // Store company in session
            if ($user->company_id) {
                Yii::$app->session->set('company_id', $user->company_id);
            }

            // Redirect based on role
            if (Yii::$app->user->can('superadmin')) {
                return $this->redirect(['site/dashboard']);
            }

            return $this->redirect(['company/dashboard', 'id' => $user->company_id]);
        }

        // Clear password field for security
        $model->password = '';
        return $this->render('index', ['model' => $model]);
    }

    /**
     * Dashboard (Main home after login)
     */
    public function actionDashboard()
    {
        $user = Yii::$app->user->identity;
        $companyId = Yii::$app->session->get('company_id');

        $boards = $departments = $actionItems = [];

        if ($user->isGroupCeo()) {
            // Group CEO can view all companies
            if ($companyId) {
                $boards = Boards::find()->where(['company_id' => $companyId])->all();
                $departments = Departments::find()->where(['company_id' => $companyId])->all();
                $actionItems = ActionItems::find()->where(['company_id' => $companyId])->all();
            } else {
                $boards = Boards::find()->all();
                $departments = Departments::find()->all();
                $actionItems = ActionItems::find()->all();
            }
        } else {
            // Normal users limited to their company
            $companyId = $companyId ?? $user->company_id;
            $boards = Boards::find()->where(['company_id' => $companyId])->all();
            $departments = Departments::find()->where(['company_id' => $companyId])->all();
            $actionItems = ActionItems::find()->where(['company_id' => $companyId])->all();
        }

        return $this->render('dashboard', [
            'boards' => $boards,
            'departments' => $departments,
            'actionItems' => $actionItems,
            'companyId' => $companyId,
            'userRole' => $user->role_name,
        ]);
    }

    /**
     * Explicit Login action (alternate route)
     */
    public function actionLogin()
    {
        return $this->redirect(['site/index']);
    }

    /**
     * Select Company after login (if applicable)
     */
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

    /**
     * Logout action
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        Yii::$app->session->destroy();
        return $this->redirect(['site/index']);
    }

    /**
     * Contact page
     */
    public function actionContact()
    {
        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * About page
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Request Password Reset
     */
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
                Yii::$app->session->setFlash('success', 'Check your email for password reset instructions.');
                return $this->redirect(['site/reset-password']);
            }
            Yii::$app->session->setFlash('error', 'Unable to send reset email. Please check your email address.');
        }

        return $this->render('requestPasswordResetToken', ['model' => $model]);
    }

    /**
     * Reset Password (token-based)
     */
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

    /**
     * Check Super Admin (AJAX)
     */
    public function actionCheckSuperAdmin($username)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $user = User::findByUsername($username);
        return ['isSuperAdmin' => $user && $user->role_id == 1];
    }
}
