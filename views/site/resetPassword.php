<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ResetPasswordForm $model */

$this->title = 'Reset Password - Service COPS Board Portal';
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-param" content="_csrf">
    <meta name="csrf-token" content="<?= Yii::$app->request->getCsrfToken() ?>">
    <title><?= Html::encode($this->title) ?></title>
    <link type="image/png" href="/favicon.ico" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="/assets/c54db357/css/bootstrap.css" rel="stylesheet">
    <link href="/web/css/bootstrap.min.css" rel="stylesheet">
    <link href="/web/css/font-awesome.min.css" rel="stylesheet">
    <link href="/web/css/login.css" rel="stylesheet">
    <link href="/web/css/airtelapp.css" rel="stylesheet">
    <link href="/web/plugins/iCheck/square/blue.css" rel="stylesheet">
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
            background: linear-gradient(rgba(171, 193, 212, 0.8), rgba(123, 149, 170, 0.8)), url('/web/img/13f2d5e2dd0d0f18b35873d0035c1b94.webp');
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
            /* margin: 0; */
            margin-top: 10px;
            margin-left: 150px;
        }

        .wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 1200px;
        }

        .cater {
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
            padding-left: 70px;
        }

        .logo {
            margin-bottom: 30px;
        }

        .logo-svg {
            width: 180px;
            height: 60px;
        }

        .logo_small_size {
            display: none;
            width: 120px;
            height: 40px;
        }

        .title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .features {
            margin-top: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .feature-item i {
            margin-right: 12px;
            width: 20px;
        }

        .login-svg {
            width: 100%;
            max-width: 400px;
            height: auto;
        }

        .right-panel {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            color: var(--text-color);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #666;
            font-size: 14px;
        }

        .instructions {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
            border-left: 4px solid var(--primary-color);
        }

        .instructions h4 {
            color: var(--text-color);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .instructions ul {
            margin: 0;
            padding-left: 20px;
            color: #666;
            font-size: 13px;
        }

        .instructions li {
            margin-bottom: 6px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            height: 45px;
            padding: 12px 12px 12px 40px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.1);
            outline: none;
        }

        .help-block {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .btn {
            height: 45px;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
        }

        .btn-loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .loading-spinner {
            display: none;
        }

        .btn-loading .loading-spinner {
            display: inline-block;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-links {
            text-align: center;
            margin: 20px 0;
        }

        .form-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .form-links a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
        }

        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--light-gray);
            color: #666;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 16px;
        }

        .form-footer p {
            color: #999;
            margin: 0;
        }

        @media (max-width: 768px) {
            .cater {
                flex-direction: column;
                min-height: auto;
            }
            
            .left-panel {
                padding: 30px 20px;
            }
            
            .right-panel {
                padding: 30px 20px;
            }
            
            .logo-svg {
                display: none;
            }
            
            .logo_small_size {
                display: block;
            }
        }

        @media (max-width: 480px) {
            .wrap {
                padding: 10px;
            }
            
            .left-panel {
                padding: 20px 15px;
            }
            
            .right-panel {
                padding: 20px 15px;
            }
            
            .title {
                font-size: 20px;
            }
            
            .form-header h2 {
                font-size: 20px;
            }
           
        }
         .illustration-container {
    display: flex;
    justify-content: center;
    align-items: center;     
    flex: 1;                 
    margin-top: 20px;      
}

.login_image {
    max-width: 100%;
    height: auto;
}
    </style>
</head>

<body>
    <div class="wrap">
        <div class="login-box">
            <div class="cater">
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
                                <text x="60" y="32" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="7">BOARD PORTAL</text>
                            </svg>
                        </div>
                        <p class="title">Set New Password</p>
                        <p class="subtitle">Create a strong new password for your Service COPS Board Portal account.</p>
                        
                        <div class="features">
                            <div class="feature-item">
                                <i class="fas fa-lock"></i>
                                <span>Password reset instructions will be emailed to you</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-at"></i>
                                <span>Check your junk mail folder if you dont recieve an email..</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <!-- SVG Illustration -->
                        <!-- <svg class="login-svg" viewBox="0 0 400 250" xmlns="http://www.w3.org/2000/svg"> -->
                                         <div class="illustration-container">
    <?= Html::img('@web/images/password_reset.png', [
        'alt' => 'Illustration',
        'class' => 'login_image',
    ]) ?>
</div>

                            <!-- Background -->
                            <rect width="400" height="250" fill="#e3f2fd" rx="10"/>
                            
                            <!-- Lock with key -->
                            <rect x="150" y="100" width="80" height="60" fill="#ffffff" stroke="#1a73e8" stroke-width="2" rx="5"/>
                            <circle cx="190" cy="120" r="15" fill="#1a73e8"/>
                            <rect x="185" y="135" width="10" height="25" fill="#1a73e8"/>
                            
                            <!-- Key -->
                            <path d="M250 120 L270 120 L275 125 L280 120 L285 125 L280 130 L275 125 L270 130 Z" fill="#0d47a1"/>
                            <circle cx="260" cy="125" r="8" fill="#0d47a1"/>
                            
                            <!-- Security Shield -->
                            <circle cx="100" cy="80" r="25" fill="#0d47a1"/>
                            <path d="M100 70 L107 77 L97 82 L95 77 Z" fill="white"/>
                        </svg>
                    </div>
                </div>

                <!-- Right Panel (Reset Form) -->
                <div class="right-panel">
                    <?php $form = ActiveForm::begin([
                        'id' => 'reset-password-form',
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
                            <h2>Set New Password</h2>
                            <p>Create a strong new password for your account</p>
                        </div>

                        <!-- Display flash messages if any -->
                        <?php if (Yii::$app->session->hasFlash('success')): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <?= Yii::$app->session->getFlash('success') ?>
                            </div>
                        <?php endif; ?>

                        <?php if (Yii::$app->session->hasFlash('error')): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= Yii::$app->session->getFlash('error') ?>
                            </div>
                        <?php endif; ?>

                        <?= $form->field($model, 'password', [
                            'template' => '
                                {label}
                                <div class="input-wrapper">
                                    <span class="icon"><i class="fas fa-lock"></i></span>
                                    {input}
                                </div>
                                {error}
                            ',
                            'inputOptions' => [
                                'type' => 'password',
                                'placeholder' => 'Enter new password',
                                'autocomplete' => 'new-password',
                                'id' => 'resetpasswordform-password'
                            ]
                        ])->label('New Password') ?>

                        <?= $form->field($model, 'password_repeat', [
                            'template' => '
                                {label}
                                <div class="input-wrapper">
                                    <span class="icon"><i class="fas fa-lock"></i></span>
                                    {input}
                                </div>
                                {error}
                            ',
                            'inputOptions' => [
                                'type' => 'password',
                                'placeholder' => 'Confirm new password',
                                'autocomplete' => 'new-password',
                                'id' => 'resetpasswordform-password_repeat'
                            ]
                        ])->label('Confirm Password') ?>

                        <?= Html::submitButton('<i class="fas fa-key"></i> <span class="btn-text">Reset Password</span> <div class="loading-spinner"><i class="fas fa-spinner fa-spin"></i></div>', [
                            'class' => 'btn btn-primary btn-block',
                            'name' => 'reset-button',
                            'id' => 'reset-button'
                        ]) ?>

                        <div class="form-links">
                            <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Login', ['site/login']) ?>
                        </div>

                        <div class="form-footer">
                            <div class="security-badge">
                                <i class="fas fa-shield-alt"></i> Secure Password Reset
                            </div>
                            <p>&copy; <?= date('Y') ?> Service COPS BOARD PORTAL</p>
                        </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/defdb9d7/jquery.js"></script>
    <script src="/assets/2a14adfd/yii.js"></script>
    <script src="/assets/2a14adfd/yii.validation.js"></script>
    <script src="/assets/2a14adfd/yii.activeForm.js"></script>
    <script>
        $(document).ready(function() {
            // Form validation and loading state
            $('#reset-password-form').on('submit', function(e) {
                let isValid = true;
                
                // Clear previous errors
                $('.help-block').text('');
                $('.form-control').removeClass('has-error');
                
                // Check password
                const password = $('#resetpasswordform-password').val();
                const passwordRepeat = $('#resetpasswordform-password_repeat').val();
                const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/;
                
                if (password === '') {
                    isValid = false;
                    $('#resetpasswordform-password').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Password is required.');
                } else if (password.length < 8) {
                    isValid = false;
                    $('#resetpasswordform-password').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Password must be at least 8 characters long.');
                } else if (!passwordRegex.test(password)) {
                    isValid = false;
                    $('#resetpasswordform-password').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Password must contain uppercase, lowercase, number and special character.');
                }
                
                // Check password confirmation
                if (passwordRepeat === '') {
                    isValid = false;
                    $('#resetpasswordform-password_repeat').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Please confirm your password.');
                } else if (password !== passwordRepeat) {
                    isValid = false;
                    $('#resetpasswordform-password_repeat').closest('.form-group').addClass('has-error')
                        .find('.help-block').text('Passwords do not match.');
                }
                
                if (isValid) {
                    // Show loading state
                    $('#reset-button').addClass('btn-loading').prop('disabled', true);
                    $('.btn-text').text('Resetting Password...');
                } else {
                    e.preventDefault();
                }
            });
            
            // Auto-focus on password field
            $('#resetpasswordform-password').focus();
        });
    </script>
</body>
</html>