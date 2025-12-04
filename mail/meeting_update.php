<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $meeting \app\models\Meetings */
/** @var $participant \app\models\MeetingParticipants */
?>
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px;">
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #e67e22; margin: 0 0 10px 0;">Meeting Updated</h1>
            <p style="color: #7f8c8d; margin: 0;">A meeting you're attending has been updated</p>
        </div>
        
        <div style="background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #e67e22;">
            <h2 style="color: #2c3e50; margin-top: 0;"><?= Html::encode($meeting->title) ?></h2>
            
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; width: 120px; color: #7f8c8d;"><strong>Date & Time:</strong></td>
                    <td style="padding: 8px 0;">
                        <?= Yii::$app->formatter->asDatetime($meeting->start_time, 'php:l, F j, Y') ?><br>
                        <?= Yii::$app->formatter->asTime($meeting->start_time, 'php:g:i A') ?> - 
                        <?= Yii::$app->formatter->asTime($meeting->end_time, 'php:g:i A') ?>
                    </td>
                </tr>
                <?php if ($meeting->location): ?>
                <tr>
                    <td style="padding: 8px 0; color: #7f8c8d;"><strong>Location:</strong></td>
                    <td style="padding: 8px 0;"><?= Html::encode($meeting->location) ?></td>
                </tr>
                <?php endif; ?>
                <?php if ($meeting->description): ?>
                <tr>
                    <td style="padding: 8px 0; color: #7f8c8d;"><strong>Description:</strong></td>
                    <td style="padding: 8px 0;"><?= nl2br(Html::encode($meeting->description)) ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

        <div style="background: #e8f4fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p style="color: #2c3e50; margin: 0; font-weight: bold;">
                ⚠️ This meeting has been updated. Please review the new details above.
            </p>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="<?= Url::to(['/meetings/sync-to-calendar', 'id' => $meeting->id], true) ?>" 
               style="background: #3498db; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
                Update Calendar
            </a>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ecf0f1;">
            <p style="color: #95a5a6; font-size: 12px; margin: 0;">
                This is an automated message from <?= Yii::$app->name ?>. 
                Please do not reply to this email.
            </p>
        </div>
    </div>
</div>