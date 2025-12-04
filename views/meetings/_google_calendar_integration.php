<?php

use yii\helpers\Html;

/** @var $model \app\models\Meetings */
/** @var $authStatus array */

$authStatus = Yii::$app->googleCalendar->getAuthStatus();
?>

<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-calendar-alt"></i> Google Calendar Integration
        </h5>
    </div>
    <div class="card-body">
        <?php if (!$authStatus['hasCredentials']): ?>
            <div class="alert alert-warning">
                <h6><i class="fas fa-exclamation-triangle"></i> Configuration Required</h6>
                <p class="mb-2">Google Calendar credentials are not configured. Please contact your administrator.</p>
            </div>
        <?php elseif (!$authStatus['authenticated']): ?>
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle"></i> Connect Google Calendar</h6>
                <p class="mb-3">Connect your Google Calendar to sync meetings automatically and receive notifications.</p>
                <?= Html::a(
                    '<i class="fas fa-plug"></i> Connect Google Calendar', 
                    ['/google-calendar/auth'], 
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                <h6><i class="fas fa-check-circle"></i> Google Calendar Connected</h6>
                <p class="mb-3">Your Google Calendar is connected and ready to sync meetings.</p>
                
                <div class="sync-status mb-3">
                    <?php if ($model->isSyncedToGoogleCalendar()): ?>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="badge badge-success badge-pill">
                                    <i class="fas fa-sync"></i> Synced to Google Calendar
                                </span>
                                <small class="text-muted d-block mt-1">
                                    Event ID: <?= substr($model->google_calendar_event_id, 0, 10) ?>...
                                </small>
                            </div>
                            <?= Html::a(
                                '<i class="fas fa-redo"></i> Re-sync', 
                                ['sync-to-calendar', 'id' => $model->id], 
                                ['class' => 'btn btn-outline-primary btn-sm']
                            ) ?>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="badge badge-warning badge-pill">
                                    <i class="fas fa-exclamation-circle"></i> Not Synced
                                </span>
                                <small class="text-muted d-block mt-1">
                                    This meeting is not yet synced to Google Calendar
                                </small>
                            </div>
                            <?= Html::a(
                                '<i class="fas fa-cloud-upload-alt"></i> Sync to Calendar', 
                                ['sync-to-calendar', 'id' => $model->id], 
                                ['class' => 'btn btn-primary btn-sm']
                            ) ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-3">
                    <?= Html::a(
                        '<i class="fas fa-unlink"></i> Disconnect', 
                        ['/google-calendar/disconnect'], 
                        [
                            'class' => 'btn btn-outline-danger btn-sm',
                            'data' => [
                                'confirm' => 'Are you sure you want to disconnect Google Calendar?',
                                'method' => 'post',
                            ]
                        ]
                    ) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Debug Information (remove in production) -->
        <?php if (YII_DEBUG): ?>
            <div class="mt-3 p-2 bg-light rounded small">
                <strong>Debug Info:</strong><br>
                Has Credentials: <?= $authStatus['hasCredentials'] ? 'Yes' : 'No' ?><br>
                Authenticated: <?= $authStatus['authenticated'] ? 'Yes' : 'No' ?><br>
                Client Configured: <?= $authStatus['clientConfigured'] ? 'Yes' : 'No' ?><br>
                Meeting Synced: <?= $model->isSyncedToGoogleCalendar() ? 'Yes' : 'No' ?><br>
                Event ID: <?= $model->google_calendar_event_id ?: 'None' ?>
            </div>
        <?php endif; ?>
    </div>
</div>