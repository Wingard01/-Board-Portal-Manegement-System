<?php

// Email template for meeting notifications

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $user app\models\Users */
/* @var $meeting app\models\Meetings */
/* @var $action string */

$userName = trim($user->first_name . ' ' . $user->last_name);
$meetingUrl = Url::to(['meetings/view', 'id' => $meeting->id], true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">
                <?= $action === 'created' ? '📅 New Meeting' : ($action === 'updated' ? '🔔 Meeting Updated' : '❌ Meeting Cancelled') ?>
            </h1>
        </div>

        <!-- Body -->
        <div style="padding: 30px;">
            <p style="font-size: 16px; margin-bottom: 20px;">
                Hi <strong><?= Html::encode($userName) ?></strong>,
            </p>

            <?php if ($action === 'created'): ?>
                <p>You have been invited to a meeting:</p>
            <?php elseif ($action === 'updated'): ?>
                <p>A meeting you're involved with has been updated:</p>
            <?php else: ?>
                <p>The following meeting has been cancelled:</p>
            <?php endif; ?>

            <!-- Meeting Card -->
            <div style="background-color: #f8f9fa; border-left: 4px solid #667eea; padding: 20px; margin: 20px 0; border-radius: 4px;">
                <h2 style="margin: 0 0 15px 0; color: #667eea; font-size: 20px;">
                    <?= Html::encode($meeting->title) ?>
                </h2>
                
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; color: #666; width: 120px;"><strong>Meeting #:</strong></td>
                        <td style="padding: 8px 0;"><?= Html::encode($meeting->meeting_number) ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #666;"><strong>Type:</strong></td>
                        <td style="padding: 8px 0;">
                            <span style="background-color: #667eea; color: white; padding: 3px 10px; border-radius: 12px; font-size: 12px; text-transform: capitalize;">
                                <?= Html::encode($meeting->meeting_type) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #666;"><strong>Date & Time:</strong></td>
                        <td style="padding: 8px 0;">
                            <?= Yii::$app->formatter->asDatetime($meeting->start_time, 'php:l, F j, Y @ g:i A') ?>
                            <br>
                            <small style="color: #999;">to <?= Yii::$app->formatter->asTime($meeting->end_time, 'php:g:i A') ?></small>
                        </td>
                    </tr>
                    <?php if ($meeting->location): ?>
                    <tr>
                        <td style="padding: 8px 0; color: #666;"><strong>Location:</strong></td>
                        <td style="padding: 8px 0;">📍 <?= Html::encode($meeting->location) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($meeting->virtual_meeting_link): ?>
                    <tr>
                        <td style="padding: 8px 0; color: #666;"><strong>Virtual Link:</strong></td>
                        <td style="padding: 8px 0;">
                            <a href="<?= Html::encode($meeting->virtual_meeting_link) ?>" style="color: #667eea; text-decoration: none;">
                                🔗 Join Meeting
                            </a>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($meeting->description): ?>
                    <tr>
                        <td colspan="2" style="padding: 15px 0 0 0;">
                            <strong style="color: #666;">Description:</strong>
                            <p style="margin: 8px 0 0 0; color: #555;">
                                <?= nl2br(Html::encode($meeting->description)) ?>
                            </p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <!-- Call to Action -->
            <?php if ($action !== 'cancelled'): ?>
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $meetingUrl ?>" style="display: inline-block; background-color: #667eea; color: white; padding: 14px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;">
                    View Meeting Details
                </a>
            </div>
            <?php endif; ?>

            <p style="color: #666; font-size: 14px; margin-top: 30px;">
                <?php if ($action === 'created'): ?>
                    Please review the meeting details and mark your attendance in the portal.
                <?php elseif ($action === 'updated'): ?>
                    Please check the updated meeting information.
                <?php else: ?>
                    This meeting has been removed from your schedule.
                <?php endif; ?>
            </p>
        </div>

        <!-- Footer -->
        <div style="background-color: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #e9ecef;">
            <p style="margin: 0; color: #666; font-size: 14px;">
                This is an automated notification from <?= Html::encode(Yii::$app->name) ?>
            </p>
            <p style="margin: 5px 0 0 0; color: #999; font-size: 12px;">
                <a href="<?= Url::to(['/meetings/index'], true) ?>" style="color: #667eea; text-decoration: none;">
                    View All Meetings
                </a>
            </p>
        </div>
    </div>
</body>
</html>


<?php
