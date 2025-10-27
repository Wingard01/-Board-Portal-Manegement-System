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
<style>
   /*  .meeting-sync-to-calendar {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        padding: 20px;
    }
    .card {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        border: none;
        border-radius: 12px;
    } */
    .card-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        border-radius: 12px 12px 0 0 !important;
        padding: 1.5rem;
    }
    .card-header h3 {
        margin: 0;
        font-weight: 600;
    }
    .card-body {
        padding: 2rem;
    }
    .card-footer {
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        padding: 1.5rem;
        border-radius: 0 0 12px 12px;
    }
    .meeting-details {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        border-left: 4px solid #007bff;
    }
    .calendar-option-card .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e9ecef;
        height: 100%;
    }
    .calendar-option-card .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .btn-block {
        width: 100%;
    }
    .sync-btn {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 6px;
        padding: 12px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        color: white;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
    .sync-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,123,255,0.3);
        color: white;
        text-decoration: none;
    }
    .google-btn {
        background: linear-gradient(135deg, #4285F4 0%, #3367D6 100%);
    }
    .outlook-btn {
        background: linear-gradient(135deg, #0078D4 0%, #106EBE 100%);
    }
    .apple-btn {
        background: linear-gradient(135deg, #000000 0%, #333333 100%);
    }
</style>

<div class="meeting-sync-to-calendar">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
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
                                            <?= Html::beginForm(['meetings/sync-to-calendar', 'id' => $meeting->id], 'post', ['class' => 'w-100']) ?>
                                                <input type="hidden" name="calendar_type" value="google">
                                                <button type="submit" class="sync-btn google-btn">
                                                    <i class="fab fa-google me-2"></i>Sync to Google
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
                                            <?= Html::beginForm(['meetings/sync-to-calendar', 'id' => $meeting->id], 'post', ['class' => 'w-100']) ?>
                                                <input type="hidden" name="calendar_type" value="outlook">
                                                <button type="submit" class="sync-btn outlook-btn">
                                                    <i class="fab fa-microsoft me-2"></i>Sync to Outlook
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
                                            <a href="<?= Url::to(['meetings/download-ics', 'id' => $meeting->id]) ?>" 
                                               class="sync-btn apple-btn">
                                                <i class="fas fa-download me-2"></i>Download ICS File
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <?= Html::a('Back to Meeting', ['meetings/view', 'id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
                    <?= Html::a('Back to Meetings List', ['meetings/index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>