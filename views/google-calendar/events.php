<?php

use yii\helpers\Html;

$this->title = 'Google Calendar Events';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="google-calendar-events">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt"></i> Google Calendar Integration
                    </h3>
                    <div class="card-tools">
                        <?= Html::a(
                            '<i class="fas fa-sync"></i> Refresh', 
                            ['', 'refresh' => 1], 
                            ['class' => 'btn btn-sm btn-outline-primary']
                        ) ?>
                        <?= Html::a(
                            '<i class="fas fa-plus"></i> View All Meetings', 
                            ['/meetings/index'], 
                            ['class' => 'btn btn-sm btn-primary']
                        ) ?>
                    </div>
                </div>
                <div class="card-body">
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

                    <!-- Authentication Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Authentication Status</h5>
                                    <?php if ($isAuthenticated): ?>
                                        <div class="alert alert-success">
                                            <i class="fas fa-check-circle"></i> 
                                            <strong>Connected to Google Calendar</strong>
                                            <p class="mb-0 mt-2">Your Google Calendar is connected and ready to sync meetings.</p>
                                        </div>
                                        <?= Html::a(
                                            '<i class="fas fa-unlink"></i> Disconnect', 
                                            ['disconnect'], 
                                            [
                                                'class' => 'btn btn-outline-danger btn-sm',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to disconnect Google Calendar?',
                                                    'method' => 'post',
                                                ]
                                            ]
                                        ) ?>
                                    <?php else: ?>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle"></i> 
                                            <strong>Not Connected</strong>
                                            <p class="mb-0 mt-2">Connect your Google Calendar to sync meetings.</p>
                                        </div>
                                        <?= Html::a(
                                            '<i class="fas fa-plug"></i> Connect Google Calendar', 
                                            ['auth'], 
                                            ['class' => 'btn btn-primary']
                                        ) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">System Meetings</h5>
                                    <div class="system-info">
                                        <p><strong>Total Meetings:</strong> <?= $totalMeetings ?></p>
                                        <p><strong>Synced to Calendar:</strong> <?= $syncedMeetings ?></p>
                                        <p><strong>Not Synced:</strong> <?= $notSyncedMeetings ?></p>
                                    </div>
                                    <?= Html::a(
                                        '<i class="fas fa-list"></i> Manage Meetings', 
                                        ['/meetings/index'], 
                                        ['class' => 'btn btn-outline-primary btn-sm']
                                    ) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar Events -->
                    <?php if ($isAuthenticated && !empty($calendarEvents)): ?>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar-check"></i> 
                                    Upcoming Calendar Events (Next 30 Days)
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Event</th>
                                                <th>Date & Time</th>
                                                <th>Location</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($calendarEvents as $event): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?= Html::encode($event['summary'] ?? 'No title') ?></strong>
                                                        <?php if (!empty($event['description'])): ?>
                                                            <br><small class="text-muted"><?= Html::encode(substr($event['description'], 0, 100)) ?>...</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (isset($event['start']['dateTime'])): ?>
                                                            <?= Yii::$app->formatter->asDatetime($event['start']['dateTime']) ?>
                                                        <?php else: ?>
                                                            <?= Yii::$app->formatter->asDate($event['start']['date']) ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= Html::encode($event['location'] ?? '') ?></td>
                                                    <td>
                                                        <span class="badge badge-<?= $event['status'] === 'confirmed' ? 'success' : 'warning' ?>">
                                                            <?= $event['status'] ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php elseif ($isAuthenticated): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            No upcoming events found in your Google Calendar for the next 30 days.
                        </div>
                    <?php endif; ?>

                    <!-- System Meetings List -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-users"></i> System Meetings
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Meeting Title</th>
                                            <th>Date & Time</th>
                                            <th>Location</th>
                                            <th>Google Calendar Sync</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($systemMeetings as $meeting): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= Html::encode($meeting->title) ?></strong>
                                                    <?php if (!empty($meeting->description)): ?>
                                                        <br><small class="text-muted"><?= Html::encode(substr($meeting->description, 0, 100)) ?>...</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?= Yii::$app->formatter->asDatetime($meeting->start_time) ?><br>
                                                    <small class="text-muted">to <?= Yii::$app->formatter->asTime($meeting->end_time) ?></small>
                                                </td>
                                                <td><?= Html::encode($meeting->location) ?></td>
                                                <td>
                                                    <?php if ($meeting->isSyncedToGoogleCalendar()): ?>
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-check"></i> Synced
                                                        </span>
                                                        <br>
                                                        <small class="text-muted">ID: <?= substr($meeting->google_calendar_event_id, 0, 8) ?>...</small>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-times"></i> Not Synced
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?= Html::a(
                                                        '<i class="fas fa-eye"></i> View', 
                                                        ['/meetings/view', 'id' => $meeting->id], 
                                                        ['class' => 'btn btn-sm btn-outline-primary']
                                                    ) ?>
                                                    <?php if (!$meeting->isSyncedToGoogleCalendar() && $isAuthenticated): ?>
                                                        <?= Html::a(
                                                            '<i class="fas fa-cloud-upload-alt"></i> Sync', 
                                                            ['/meetings/sync-to-calendar', 'id' => $meeting->id], 
                                                            ['class' => 'btn btn-sm btn-primary']
                                                        ) ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>