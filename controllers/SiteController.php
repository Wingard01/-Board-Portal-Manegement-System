<?php

namespace app\controllers;

use app\models\ActionItems;
use app\models\Boards;
use app\models\Departments;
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
            'only' => ['logout', 'dashboard'], // protect these actions
            'rules' => [
                [
                    'actions' => ['logout', 'dashboard'],
                    'allow' => true,
                    'roles' => ['@'], // only logged-in users
                ],
            ],
            'denyCallback' => function ($rule, $action) {
                // Redirect guests to the login page (site/index)
                return Yii::$app->response->redirect(['site/index']);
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
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
   public function actionIndex()
    {
        $this->layout = 'mainlog';
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post())) {
            \Yii::info('Login attempt for username: ' . $model->username, __METHOD__);
            if ($model->login()) {
                $user = $model->getUser();
                \Yii::info('User found: ' . ($user ? 'id=' . $user->id . ', role_id=' . $user->role_id . ', company_id=' . ($user->company_id ?? 'null') : 'null'), __METHOD__);
                
                if ($user && $user->role_id == 1) {
                    \Yii::info('Redirecting super admin to site/dashboard', __METHOD__);
                    return $this->redirect(['site/dashboard']);
                } else {
                    // Prioritize user->company_id if available
                    $companyId = $user->company_id ?? $model->company_id;
                    if (!$companyId) {
                        \Yii::error('No company_id available for regular user: ' . $model->username, __METHOD__);
                        $model->addError('company_id', 'Company selection is required.');
                        return $this->render('index', ['model' => $model]);
                    }
                    
                    // Validate company exists
                    $company = Company::findOne($companyId);
                    if (!$company) {
                        \Yii::error('Invalid company_id: ' . $companyId . ' for user: ' . $model->username, __METHOD__);
                        $model->addError('company_id', 'Selected company does not exist.');
                        return $this->render('index', ['model' => $model]);
                    }
                    
                    // Ensure user is associated with the company
                    if ($user->company_id && $user->company_id != $companyId) {
                        \Yii::error('User company_id mismatch: user.company_id=' . $user->company_id . ', form.company_id=' . $model->company_id, __METHOD__);
                        $model->addError('company_id', 'You are not associated with the selected company.');
                        return $this->render('index', ['model' => $model]);
                    }
                    
                    \Yii::info('Redirecting regular user to company/dashboard, company_id: ' . $companyId, __METHOD__);
                    Yii::$app->session->set('company_id', $companyId);
                    return $this->redirect(['company/dashboard', 'id' => $companyId]);
                }
            } else {
                \Yii::info('Login failed: ' . json_encode($model->getErrors()), __METHOD__);
            }
        }

        $model->password = '';
        return $this->render('index', ['model' => $model]);
    }

    public function actionCheckSuperAdmin($username)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $user = User::findByUsername($username);
        \Yii::info('Check super admin for username: ' . $username . ', isSuperAdmin: ' . ($user && $user->role_id == 1 ? 'true' : 'false'), __METHOD__);
        return ['isSuperAdmin' => $user && $user->role_id == 1];
    }
public function actionDashboard()
{
    $user = Yii::$app->user->identity;
    $companyId = Yii::$app->session->get('company_id');

    // Default queries
    $boards = $departments = $actionItems = [];

    if ($user->isGroupCeo()) {
        if ($companyId) {
            // GroupCEO viewing a specific company
            $boards = Boards::find()->where(['company_id' => $companyId])->all();
            $departments = Departments::find()->where(['company_id' => $companyId])->all();
            $actionItems = ActionItems::find()->where(['company_id' => $companyId])->all();
        } else {
            // GroupCEO viewing group-wide dashboard (all companies)
            $boards = Boards::find()->all();
            $departments = Departments::find()->all();
            $actionItems = ActionItems::find()->all();
            $companyId = null; // indicate group view
        }
    } else {
        // All other users: filter by their company_id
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
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
{
    $this->layout = 'mainlog';

    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new LoginForm();

    if ($model->load(Yii::$app->request->post()) && $model->login()) {

        $user = Yii::$app->user->identity;

        // If user has multiple companies
        $companies = $user->getCompanies()->all(); // assumes you have a getCompanies() relation
        if (count($companies) > 1) {
            // redirect to company selection page
            return $this->redirect(['site/select-company']);
        }

        // Single company: set company in session
        $companyId = $user->company_id ?? ($companies[0]->id ?? null);
        Yii::$app->session->set('company_id', $companyId);

        // Redirect to dashboard
        return $this->redirect(['site/dashboard']);
    }

    $model->password = '';

    return $this->render('login', [
        'model' => $model,
    ]);
}


public function actionSelectCompany()
{
    if (Yii::$app->user->isGuest) {
        return $this->redirect(['site/login']);
    }

    $user = Yii::$app->user->identity;

    // Only GroupCEO can switch companies
    if (!$user->isGroupCeo()) {
        // Non-GroupCEO users are redirected to their company dashboard
        $companyId = $user->company_id;
        Yii::$app->session->set('company_id', $companyId);
        return $this->redirect(['site/dashboard']);
    }

    // Get all companies for GroupCEO
    $companies = \app\models\Company::find()->all();

    // If form is submitted
    if ($companyId = Yii::$app->request->post('company_id')) {
        Yii::$app->session->set('company_id', $companyId);

        // If companyId is null, redirect to group-level dashboard
        if ($companyId == 0) {
            return $this->redirect(['site/group-dashboard']);
        }

        return $this->redirect(['site/dashboard']);
    }

    return $this->render('select-company', [
        'companies' => $companies,
    ]);
}


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    /** Contact page */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /** About page */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Request password reset (Forgot Password)
     */
    public function actionRequestPasswordReset()
    {
        $this->layout = 'mainlog';
        $model = new PasswordResetRequestForm();

        // AJAX validation
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        // Process form submission
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success',
                    'Check your email for further instructions. If you don\'t receive an email, please check your spam folder.'
                );
                // Redirect to reset password page after successful email send
                return $this->redirect(['site/reset-password']);
            } else {
                Yii::$app->session->setFlash('error',
                    'Sorry, we are unable to reset the password for that email address. Make sure it is registered.'
                );
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }
          
    /**
     * Reset password (using token)
     */
    public function actionResetPassword($token = null)
    {
        $this->layout = 'mainlog';

        // If no token provided, show the reset password form directly
        if ($token === null) {
            $model = new ResetPasswordForm();
            return $this->render('resetPassword', [
                'model' => $model,
            ]);
        }

        // If token is provided, validate it and proceed with password reset
        try {
            $model = new ResetPasswordForm($token);
            
            Yii::info("Password reset initiated for token: " . $token);
            Yii::info("User found: " . ($model->user ? $model->user->username : 'NONE'));
            
        } catch (\InvalidArgumentException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['site/request-password-reset']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            Yii::info("Form loaded and validated, proceeding with password reset");
            
            if ($model->resetPassword()) {
                Yii::info("Password reset completed successfully");
                
                // FINAL VERIFICATION: Test login with new password
                $testUser = User::findOne($model->user->id);
                $finalTest = $testUser->validatePassword($model->password);
                
                Yii::info("Final password verification: " . ($finalTest ? 'SUCCESS - Ready for login' : 'FAILED - Login will not work'));
                
                if ($finalTest) {
                    Yii::$app->session->setFlash('success', 
                        'Password successfully changed. You can now login with your new password.'
                    );
                } else {
                    Yii::$app->session->setFlash('error', 
                        'Password was reset but there may be an issue. Please try logging in, or reset your password again if needed.'
                    );
                }
                
                return $this->redirect(['site/login']);
            } else {
                Yii::error("Password reset failed in controller");
                Yii::$app->session->setFlash('error', 
                    'Sorry, we were unable to reset your password. Please try again.'
                );
            }
        } else {
            if ($model->hasErrors()) {
                Yii::error("Form validation errors: " . print_r($model->errors, true));
            }
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }
}