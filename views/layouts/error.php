<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this \yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception \yii\web\HttpException */

$this->title = $name;
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .error-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .error-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        }
        
        .error-icon {
            font-size: 80px;
            margin-bottom: 20px;
            color: #ff6b6b;
            animation: bounce 2s infinite;
        }
        
        .error-title {
            color: #333;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .error-code {
            background: #f8f9fa;
            padding: 8px 16px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
            font-weight: 600;
            color: #666;
            border: 2px dashed #dee2e6;
        }
        
        .error-message {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #4ecdc4;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(90deg, #4ecdc4, #44a08d);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(78, 205, 196, 0.3);
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #666;
            border: 2px solid #dee2e6;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }
        
        .btn-icon {
            font-size: 16px;
        }
        
        .tech-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: left;
            font-size: 12px;
            color: #888;
            border: 1px dashed #dee2e6;
        }
        
        .tech-details summary {
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 10px;
            color: #666;
        }
        
        .tech-details pre {
            background: white;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            margin-top: 10px;
            font-size: 11px;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @media (max-width: 600px) {
            .error-container {
                padding: 30px 20px;
            }
            
            .error-title {
                font-size: 24px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        
        <h1 class="error-title"><?= Html::encode($this->title) ?></h1>
        
        <?php if ($exception->statusCode): ?>
        <div class="error-code">
            Error <?= $exception->statusCode ?>
        </div>
        <?php endif; ?>
        
        <div class="error-message">
            <i class="fas fa-info-circle"></i>
            <?= nl2br(Html::encode($message)) ?>
        </div>
        
        <div class="action-buttons">
            <a href="<?= Yii::$app->homeUrl ?>" class="btn btn-primary">
                <i class="fas fa-home btn-icon"></i>
                Go to Homepage
            </a>
            
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left btn-icon"></i>
                Go Back
            </a>
            
            <?php if (!YII_DEBUG && Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['site/login']) ?>" class="btn btn-secondary">
                <i class="fas fa-sign-in-alt btn-icon"></i>
                Login
            </a>
            <?php endif; ?>
            
            <?php if (YII_ENV_DEV): ?>
            <button onclick="location.reload()" class="btn btn-secondary">
                <i class="fas fa-redo btn-icon"></i>
                Reload Page
            </button>
            <?php endif; ?>
        </div>
        
        <?php if (YII_DEBUG): ?>
        <details class="tech-details">
            <summary>
                <i class="fas fa-bug"></i>
                Technical Details (Debug Mode)
            </summary>
            <pre><?= Html::encode($exception) ?></pre>
        </details>
        <?php endif; ?>
    </div>
</body>
</html>