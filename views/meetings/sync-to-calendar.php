<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $this \yii\web\View */
/** @var $meeting \app\models\Meetings */

$this->title = 'Sync Meeting to Calendar';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
/* Import common styles from create view */
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 20px;
    position: relative;
}
.double-line::after {
    content: '';
    display: block;
    width: 100%;
    border-top: 2px solid #1a73e8;
    position: absolute;
    top: 3px;
    left: 0;
}

/* Make all form labels bold */
label {
    font-weight: 700;
    color: #4b4a4aff;
}

.form-header {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgb(10,12,14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.form-header i { 
    font-size: 1.1rem; 
    color: rgb(10,12,14); 
}

.icon-circle {
    background-color: #fff;
    border: 2px solid #000;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
    margin-right: 8px;
}
.icon-circle i { 
    font-size: 10px; 
    color: #000; 
}

/* Card styling */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
    width: 100%;
    margin: 0;
}

/* Button styling */
.btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

.btn.btn-outline-secondary {
    border-color: #6c757d !important;
    color: #6c757d !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn.btn-outline-secondary:hover {
    background-color: #6c757d !important;
    color: #fff !important;
}

.btn.btn-secondary {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #fff !important;
}

.btn.btn-secondary:hover {
    background-color: #5a6268 !important;
    border-color: #5a6268 !important;
}

.btn.btn-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Ensure button icons are properly colored */
.btn.btn-primary i,
.btn.btn-success i {
    color: #fff !important;
}

.btn.btn-outline-secondary i {
    color: #6c757d !important;
}

.btn.btn-outline-secondary:hover i {
    color: #fff !important;
}

/* Calendar option cards */
.calendar-option-card .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #dee2e6;
    height: 100%;
    border-radius: 0.5rem;
}
.calendar-option-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.calendar-option-card .card-body {
    padding: 1.5rem;
}

.sync-btn {
    background: linear-gradient(135deg, #1a73e8 0%, #155ab6 100%);
    border: none;
    border-radius: 6px;
    padding: 10px 16px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    color: white;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    width: 100%;
}
.sync-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(26, 115, 232, 0.3);
    color: white;
    text-decoration: none;
}

.google-btn {
    background: linear-gradient(135deg, #4285F4 0%, #3367D6 100%) !important;
}

.outlook-btn {
    background: linear-gradient(135deg, #0078D4 0%, #106EBE 100%) !important;
}

.apple-btn {
    background: linear-gradient(135deg, #000000 0%, #333333 100%) !important;
}

/* Meeting details box */
.meeting-details {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    border-left: 4px solid #1a73e8;
    margin-bottom: 1.5rem;
}

.meeting-details h5 {
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
    font-size: 1rem;
}

.meeting-details .row {
    margin-bottom: 0.5rem;
}

.meeting-details strong {
    color: #495057;
    font-weight: 600;
}

/* Calendar options heading */
.calendar-options h5 {
    font-weight: 600;
    color: #495057;
    margin-bottom: 1.5rem;
    font-size: 1rem;
}

/* Calendar icons */
.calendar-option-card .fab {
    font-size: 48px;
    margin-bottom: 0.75rem;
}

.calendar-option-card h5 {
    font-weight: 600;
    color: #495057;
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.calendar-option-card .text-muted {
    font-size: 0.85rem;
    margin-bottom: 1rem;
    color: #6c757d !important;
}

/* Form styling */
.w-100 form {
    margin-bottom: 0;
}

/* Footer button spacing */
.card-footer .btn {
    margin-right: 0.5rem;
}

/* Remove any bootstrap container constraints */
.meeting-sync-to-calendar .container {
    max-width: 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}

/* Make the entire view full width */
.meeting-sync-to-calendar {
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
}

/* Ensure all content inside uses full width */
.meeting-sync-to-calendar > .row,
.meeting-sync-to-calendar > .row > .col {
    padding-left: 0;
    padding-right: 0;
    margin-left: 0;
    margin-right: 0;
}

/* Placeholder styling */
::placeholder { 
    color: #6c757d !important; 
    opacity: 1 !important; 
}
::-webkit-input-placeholder { 
    color: #6c757d !important; 
}
:-ms-input-placeholder { 
    color: #6c757d !important; 
}
::-ms-input-placeholder { 
    color: #6c757d !important; 
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .calendar-option-card .col-md-4 {
        margin-bottom: 1rem;
    }
    
    .calendar-option-card .card-body {
        padding: 1rem;
    }
    
    .sync-btn {
        padding: 8px 12px;
        font-size: 0.85rem;
    }
    
    .card-footer .btn {
        width: 100%;
        margin-bottom: 0.5rem;
        margin-right: 0;
        justify-content: center;
    }
    
    .card-footer .btn:last-child {
        margin-bottom: 0;
    }
}

@media (max-width: 576px) {
    .shadow-card {
        padding: 0.75rem 1rem;
    }
    
    .meeting-details {
        padding: 1rem;
    }
    
    .calendar-option-card .fab {
        font-size: 36px;
    }
    
    .calendar-option-card h5 {
        font-size: 0.95rem;
    }
}
CSS;
$this->registerCss($css);
?>

<div class="meeting-sync-to-calendar">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <!-- Header with double line design -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-calendar-alt"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="card shadow-card">
                        <!-- Meeting Details -->
                        <div class="meeting-details">
                            <h5>
                                <i class="fas fa-info-circle text-primary mr-2"></i>
                                Meeting Details
                            </h5>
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
                            <h5>
                                <i class="fas fa-calendar-check text-primary mr-2"></i>
                                Choose your calendar:
                            </h5>
                            
                            <div class="row">
                                <!-- Google Calendar -->
                                <div class="col-md-4 mb-3">
                                    <div class="calendar-option-card text-center">
                                        <div class="card">
                                            <div class="card-body">
                                                <i class="fab fa-google" style="color: #4285F4;"></i>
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
                                                <i class="fab fa-microsoft" style="color: #0078D4;"></i>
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
                                                <i class="fab fa-apple" style="color: #000;"></i>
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

                        <!-- Footer with action buttons -->
                        <div class="card-footer mt-4">
                            <?= Html::a('<i class="fa fa-arrow-left"></i>&nbsp;&nbsp;Back to Meeting', ['meetings/view', 'id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
                            <?= Html::a('Back to Meetings List', ['meetings/index'], ['class' => 'btn btn-outline-secondary']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>