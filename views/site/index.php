<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Company;

$this->title = 'Service Cops - Board Portal';

// Fetch companies for dropdown
$companies = Company::find()->select(['id', 'name'])->all();
$companyList = \yii\helpers\ArrayHelper::map($companies, 'id', 'name');
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-param" content="_csrf">
    <meta name="csrf-token" content="<?= Yii::$app->request->getCsrfToken() ?>">
    <title><?= Html::encode($this->title) ?></title>
    <link rel="icon" type="image/png" href="/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/css/bootstrap.min.css">
    <style>
        :root {
            --primary-color: #1a73e8;
            --secondary-color: #0d47a1;
            --text-color: #333;
            --light-gray: #f5f5f5;
            --border-color: #ddd;
            --error-color: #dc3545;
            --success-color: #28a745;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            background: linear-gradient(rgba(171, 193, 212, 0.8), rgba(123, 149, 170, 0.8)),
                        url('https://www.schoolpay.co.ug/web/img/13f2d5e2dd0d0f18b35873d0035c1b94.webp');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px;
            margin: 0;
            margin-top: 130px;
        }
        
        .container {
            max-width: 1200px;
            width: 100%;
        }
        
        .login-container {
            display: flex;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            min-height: 300px;
            width: 950px;
        }
        
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .content {
            text-align: center;
        }
        
        .logo {
            margin-bottom: 30px;
        }
        
        .logo-svg {
            width: 180px;
            height: 60px;
            margin: 0 auto 20px;
        }
        
        .logo_small_size {
            display: none;
        }
        
        .title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .subtitle {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        
        .features {
            text-align: left;
            margin-top: 25px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }
        
        .feature-item i {
            margin-right: 10px;
            color: #a8d5baff;
            font-size: 14px;
        }
        
        .login-svg {
            width: 100%;
            max-width: 400px;
            height: 250px;
            margin: 0 auto;
        }
        
        .right-panel {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-form {
            max-width: 400px;
            width: 100%;
            margin: 0 auto;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-header h2 {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
        }
        
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-wrapper .icon {
            position: absolute;
            left: 15px;
            color: #777;
            z-index: 2;
            pointer-events: none;
        }
        
        .input-wrapper .toggle-icon {
            position: absolute;
            right: 15px;
            color: #777;
            z-index: 2;
            cursor: pointer;
            pointer-events: auto;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
            background: #fafafa;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.2);
            background: white;
        }
        
        .has-error .form-control {
            border-color: var(--error-color);
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.2);
        }
        
        #password-field {
            padding-right: 45px;
        }
        
        .form-control-select {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 16px;
            background: #fafafa;
            transition: border-color 0.3s;
        }
        
        .form-control-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.2);
            background: white;
        }
        
        .btn {
            width: 100%;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: var(--secondary-color);
        }
        
        .btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        
        .form-links {
            text-align: center;
            margin: 20px 0;
        }
        
        .form-links a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .form-links a:hover {
            text-decoration: underline;
        }
        
        hr {
            margin: 25px 0;
            border: none;
            border-top: 1px solid var(--border-color);
        }
        
        .form-footer {
            text-align: center;
            color: #666;
        }
        
        .form-footer p {
            margin-bottom: 8px;
        }
        
        .form-footer a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .security-badge {
            display: inline-flex;
            align-items: center;
            background: #f0f7f0;
            color: var(--primary-color);
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .security-badge i {
            margin-right: 5px;
        }
        
        .help-block {
            color: var(--error-color);
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .loading-spinner {
            display: none;
            margin-right: 8px;
        }
        
        .btn-loading .loading-spinner {
            display: inline-block;
        }
        
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
            }
            
            .left-panel {
                padding: 30px;
            }
            
            .right-panel {
                padding: 30px;
            }
            
            .logo_small_size {
                display: block;
                margin: 0 auto;
            }
            
            .logo img:first-child {
                display: none;
            }
            
            .features {
                text-align: center;
            }
            
            .feature-item {
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .left-panel, .right-panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-container">
            <!-- Left Panel -->
            <div class="left-panel">
                <div class="content">
                    <div class="logo">
                        <!-- SVG Logo -->
                        <svg class="logo-svg" viewBox="0 0 180 60" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#1a73e8"/>
                                    <stop offset="100%" stop-color="#0d47a1"/>
                                </linearGradient>
                            </defs>
                            <rect x="0" y="0" width="180" height="60" fill="url(#logoGradient)" rx="8"/>
                            <rect x="5" y="5" width="170" height="50" fill="#1a73e8" rx="5" opacity="0.9"/>
                            <text x="90" y="30" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="14" font-weight="bold">SERVICE COPS</text>
                            <text x="90" y="45" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="10">BOARD PORTAL</text>
                        </svg>
                        
                        <!-- Small logo for mobile -->
                        <svg class="logo_small_size" width="120" height="40" viewBox="0 0 120 40" xmlns="http://www.w3.org/2000/svg">
                            <rect width="120" height="40" fill="#1a73e8" rx="5"/>
                            <text x="60" y="22" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="10" font-weight="bold">SERVICE COPS</text>
                            <text x="60" y="32" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="7">DMS</text>
                        </svg>
                    </div>
                    <p class="title">Board Portal</p>
                    <div class="features">
                        <div class="feature-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Access confidential meeting materials, collaborate on documents,</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-search"></i>
                            <span>Remote Governance and Voting Tools</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users"></i>
                            <span>Role-based access control</span>
                        </div>
                    </div>
                </div>
                <div>
                    <?= Html::img('@web/images/password_reset.png', [
                        'alt' => 'Illustration',
                        'class' => 'login_image',
                    ]) ?>
                </div>
            </div>

            <!-- Right Panel (Login Form) -->
            <div class="right-panel">
                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'options' => ['class' => 'login-form'],
                    'fieldConfig' => [
                        'options' => ['class' => 'form-group'],
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label'],
                        'inputOptions' => ['class' => 'form-control'],
                        'errorOptions' => ['class' => 'help-block'],
                    ],
                ]); ?>

                    <div class="form-header">
                        <h2>Access Your Account</h2>
                        <p>Sign in to Service COPS Board Portal</p>
                    </div>

                    <!-- Display flash messages if any -->
                    <?php if (Yii::$app->session->hasFlash('success')): ?>
                        <div class="alert alert-success">
                            <?= Yii::$app->session->getFlash('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (Yii::$app->session->hasFlash('error')): ?>
                        <div class="alert alert-danger">
                            <?= Yii::$app->session->getFlash('error') ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group" id="company-field">
                        <?= $form->field($model, 'company_id', [
                            'template' => '
                                {label}
                                <div class="input-wrapper">
                                    <span class="icon"><i class="fas fa-building"></i></span>
                                    {input}
                                </div>
                                {error}
                            ',
                            'inputOptions' => [
                                'class' => 'form-control form-control-select',
                                'id' => 'loginform-company_id'
                            ]
                        ])->dropDownList($companyList, ['prompt' => 'Select a company']) ?>
                    </div>

                    <?= $form->field($model, 'username', [
                        'template' => '
                            {label}
                            <div class="input-wrapper">
                                <span class="icon"><i class="fas fa-user"></i></span>
                                {input}
                            </div>
                            {error}
                        ',
                        'inputOptions' => [
                            'placeholder' => 'Enter your username or email',
                            'autocomplete' => 'username',
                            'id' => 'loginform-username'
                        ]
                    ])->label('Username') ?>

                    <?= $form->field($model, 'password', [
                        'template' => '
                            {label}
                            <div class="input-wrapper">
                                <span class="icon"><i class="fas fa-lock"></i></span>
                                {input}
                                <span class="toggle-icon" id="toggleBtn"><i class="fas fa-eye"></i></span>
                            </div>
                            {error}
                        ',
                        'inputOptions' => [
                            'type' => 'password',
                            'placeholder' => 'Enter your password',
                            'autocomplete' => 'current-password',
                            'id' => 'password-field',
                            'class' => 'form-control password-field'
                        ]
                    ])->label('Password') ?>

                    <?= $form->field($model, 'rememberMe')->checkbox([
                        'template' => "<div class=\"form-check\">{input} {label}</div>\n<div>{error}</div>",
                    ]) ?>

                    <?= Html::submitButton('<i class="fas fa-sign-in-alt"></i> <span class="btn-text">Login to System</span> <div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i></div>', [
                        'class' => 'btn btn-primary btn-block',
                        'name' => 'login-button',
                        'id' => 'login-button'
                    ]) ?>

                    <div class="form-links">
                        <?= Html::a('Forgot Password?', ['site/request-password-reset']) ?><br>
                    </div>

                    <hr>

                    <div class="form-footer">
                        <div class="security-badge">
                            <i class="fas fa-shield-alt"></i> Secure Login
                        </div>
                        <p>&copy; 2025 Service COPS BOARD PORTAL</p>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Toggle password visibility
            $("#toggleBtn").click(function() {
                const passwordField = $("#password-field");
                const toggleIcon = $("#toggleBtn i");
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    toggleIcon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    toggleIcon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            // Check if user is super admin via AJAX
            $('#loginform-username').on('input', function() {
                const username = $(this).val().trim();
                if (username.length > 2) {
                    $.ajax({
                        url: '<?= \yii\helpers\Url::to(['site/check-super-admin']) ?>',
                        data: { username: username },
                        success: function(response) {
                            if (response.isSuperAdmin) {
                                $('#company-field').hide();
                                $('#loginform-company_id').val(''); // Clear company selection
                            } else {
                                $('#company-field').show();
                            }
                        }
                    });
                } else {
                    $('#company-field').show();
                }
            });
            
            // Form validation and loading state
            $('#login-form').on('submit', function(e) {
                let isValid = true;
                
                // Clear previous errors
                $('.help-block').text('');
                $('.form-group').removeClass('has-error');
                
                // Check if company is selected (only for non-super admins)
                const companyId = $('#loginform-company_id').val();
                if ($('#company-field').is(':visible') && !companyId) {
                    isValid = false;
                    $('#loginform-company_id').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Please select a company.');
                }
                
                // Check if username is filled
                const username = $('#loginform-username').val().trim();
                if (username === '') {
                    isValid = false;
                    $('#loginform-username').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Username is required.');
                }
                
                // Check if password is filled
                const password = $('#password-field').val().trim();
                if (password === '') {
                    isValid = false;
                    $('#password-field').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Password is required.');
                }
                
                if (isValid) {
                    // Show loading state
                    $('#login-button').addClass('btn-loading').prop('disabled', true);
                    $('.btn-text').text('Authenticating...');
                } else {
                    e.preventDefault();
                }
            });
            
            // Real-time validation
            $('#loginform-company_id, #loginform-username, #password-field').on('input change', function() {
                const field = $(this);
                const value = field.val();
                
                if ($(this).is('#loginform-company_id') && !$('#company-field').is(':visible')) {
                    return; // Skip validation for company field if hidden
                }
                
                if (!value) {
                    field.closest('.form-group').addClass('has-error');
                } else {
                    field.closest('.form-group').removeClass('has-error')
                        .find('.help-block').text('');
                }
            });
            
            // Auto-focus on username field
            $('#loginform-username').focus();
        });
    </script>
</body>
</html>