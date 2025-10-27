<?php
/** @var string $participantName */
/** @var string $message */
/** @var app\models\Meetings $meeting */
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3498db; color: white; padding: 20px; text-align: center; }
        .content { background: #f8f9fa; padding: 20px; border: 1px solid #ddd; }
        .meeting-info { background: #e3f2fd; padding: 15px; margin: 15px 0; border-left: 4px solid #2196f3; }
        .footer { text-align: center; margin-top: 20px; padding: 20px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Meeting Notification</h1>
        </div>
        
        <div class="content">
            <p>Dear <?= Html::encode($participantName) ?>,</p>
            
            <div class="meeting-info">
                <h3>Meeting: <?= Html::encode($meeting->title) ?></h3>
                <p><strong>Date:</strong> <?= Yii::$app->formatter->asDatetime($meeting->meeting_date ?? $meeting->date) ?></p>
                <p><strong>Location:</strong> <?= Html::encode($meeting->location ?? 'To be determined') ?></p>
            </div>
            
            <div style="white-space: pre-line;"><?= nl2br(Html::encode($message)) ?></div>
        </div>
        
        <div class="footer">
            <p>Best regards,<br><?= Yii::$app->name ?></p>
        </div>
    </div>
</body>
</html>