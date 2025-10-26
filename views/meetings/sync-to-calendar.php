<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var $this \yii\web\View */
/** @var $meeting \app\models\Meetings */

$this->title = 'Sync Meeting to Calendar';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="meeting-sync-to-calendar">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sync "<?= Html::encode($meeting->title) ?>" to Calendar</h3>
                </div>
                <div class="card-body">
                    <!-- Meeting Details -->
                    <div class="meeting-details mb-4">
                        <h5>Meeting Details:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Title:</strong> <?= Html::encode($meeting->title) ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Date & Time:</strong> 
                                <?= Yii::$app->formatter->asDatetime($meeting->start_time) ?> - 
                                <?= Yii::$app->formatter->asTime($meeting->end_time) ?>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <strong>Location:</strong> <?= Html::encode($meeting->location) ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Duration:</strong> 
                                <?= round((strtotime($meeting->end_time) - strtotime($meeting->start_time)) / 60) ?> minutes
                            </div>
                        </div>
                        <?php if ($meeting->description): ?>
                        <div class="row mt-2">
                            <div class="col-12">
                                <strong>Description:</strong><br>
                                <?= nl2br(Html::encode($meeting->description)) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Calendar Options -->
                    <div class="calendar-options">
                        <h5>Choose your calendar:</h5>
                        
                        <div class="row">
                            <!-- Google Calendar -->
                            <div class="col-md-4 mb-3">
                                <div class="calendar-option-card text-center">
                                    <div class="card">
                                        <div class="card-body">
                                            <i class="fab fa-google" style="font-size: 48px; color: #4285F4;"></i>
                                            <h5 class="mt-2">Google Calendar</h5>
                                            <p class="text-muted">Add to your Google Calendar</p>
                                            <?= Html::beginForm(['sync-to-calendar', 'id' => $meeting->id], 'post', ['style' => 'display: inline;']) ?>
                                                <input type="hidden" name="calendar_type" value="google">
                                                <button type="submit" class="btn btn-primary btn-block">
                                                    Sync to Google
                                                </button>
                                            <?= Html::endForm() ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Outlook Calendar -->
                            <div class="col-md-4 mb-3">
                                <div class="calendar-option-card text-center">
                                    <div class="card">
                                        <div class="card-body">
                                            <i class="fab fa-microsoft" style="font-size: 48px; color: #0078D4;"></i>
                                            <h5 class="mt-2">Outlook Calendar</h5>
                                            <p class="text-muted">Add to your Outlook Calendar</p>
                                            <?= Html::beginForm(['sync-to-calendar', 'id' => $meeting->id], 'post', ['style' => 'display: inline;']) ?>
                                                <input type="hidden" name="calendar_type" value="outlook">
                                                <button type="submit" class="btn btn-primary btn-block">
                                                    Sync to Outlook
                                                </button>
                                            <?= Html::endForm() ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Apple/ICS Calendar -->
                            <div class="col-md-4 mb-3">
                                <div class="calendar-option-card text-center">
                                    <div class="card">
                                        <div class="card-body">
                                            <i class="fab fa-apple" style="font-size: 48px; color: #000;"></i>
                                            <h5 class="mt-2">Apple Calendar</h5>
                                            <p class="text-muted">Download ICS file</p>
                                            <a href="<?= Url::to(['download-ics', 'id' => $meeting->id]) ?>" 
                                               class="btn btn-primary btn-block">
                                                Download ICS File
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <?= Html::a('Back to Meeting', ['view', 'id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
                    <?= Html::a('Back to Meetings List', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>