<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */
/** @var ActiveForm $form */

$this->title = 'Service Cops - Board Portal';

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
            background: linear-gradient(rgba(171, 193, 212, 0.8), rgba(123, 149, 170, 0.8)), url('https://www.schoolpay.co.ug/web/img/13f2d5e2dd0d0f18b35873d0035c1b94.webp');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            margin-left: 15%;
            margin-top: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px;
            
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
            min-height: 600px;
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
                    <p class="title">Secure Board Management Document Portal</p>
                    <p class="subtitle">A secure, centralized digital platform for board members and executives.</p>
                    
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
                            <i class="fas fa-history"></i>
                            <span>Complete audit trail & version control</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users"></i>
                            <span>Role-based access control</span>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- SVG Illustration -->
                    <svg class="login-svg" viewBox="0 0 400 250" xmlns="http://www.w3.org/2000/svg">
                        <!-- Background -->
                        <rect width="400" height="250" fill="#e3f2fd" rx="10"/>
                        
                        <!-- Filing Cabinet -->
                        <rect x="150" y="80" width="100" height="120" fill="#0d47a1" rx="3"/>
                        <rect x="160" y="90" width="80" height="25" fill="#1a73e8" rx="2"/>
                        <rect x="160" y="125" width="80" height="25" fill="#1a73e8" rx="2"/>
                        <rect x="160" y="160" width="80" height="25" fill="#1a73e8" rx="2"/>
                        
                        <!-- Documents -->
                        <rect x="80" y="100" width="40" height="50" fill="#e8f4e8" rx="2" stroke="#1a73e8" stroke-width="1"/>
                        <rect x="85" y="105" width="30" height="5" fill="#1a73e8"/>
                        <rect x="85" y="115" width="25" height="3" fill="#1a73e8" opacity="0.7"/>
                        <rect x="85" y="122" width="20" height="3" fill="#1a73e8" opacity="0.7"/>
                        
                        <rect x="280" y="100" width="40" height="50" fill="#e8f4e8" rx="2" stroke="#1a73e8" stroke-width="1"/>
                        <rect x="285" y="105" width="30" height="5" fill="#1a73e8"/>
                        <rect x="285" y="115" width="25" height="3" fill="#1a73e8" opacity="0.7"/>
                        <rect x="285" y="122" width="20" height="3" fill="#1a73e8" opacity="0.7"/>
                        
                        <!-- Security Shield -->
                        <circle cx="200" cy="50" r="20" fill="#0d47a1"/>
                        <path d="M200 40 L207 47 L197 52 L195 47 Z" fill="white"/>
                        
                        <!-- Magnifying Glass -->
                        <circle cx="320" cy="180" r="12" fill="none" stroke="#1a73e8" stroke-width="2"/>
                        <line x1="328" y1="188" x2="340" y2="200" stroke="#1a73e8" stroke-width="2"/>
                    </svg>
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
                    ])->label('Username or Email') ?>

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
                        <?= Html::a('Need an account? Contact Administrator', 'mailto:customerservice@servicecops.com') ?>
                    </div>

                    <hr>

                    <div class="form-footer">
                        <p><i class="fas fa-phone"></i> IT Support: <a href="tel:+256 414 597 599">+256 414 597 599</a></p>
                        <p><i class="fas fa-envelope"></i> <a href="mailto:customerservice@servicecops.com">customerservice@servicecops.com</a></p>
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
            
            // Form validation and loading state
            $('#login-form').on('submit', function(e) {
                let isValid = true;
                
                // Clear previous errors
                $('.help-block').text('');
                $('.form-group').removeClass('has-error');
                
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
            $('#loginform-username, #password-field').on('input', function() {
                const field = $(this);
                const value = field.val().trim();
                
                if (value === '') {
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