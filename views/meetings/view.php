<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use app\models\Documents;

/** @var $this \yii\web\View */
/** @var $model \app\models\Meetings */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Helper function to safely get count of items (handles both arrays and objects)
function safeCount($items) {
    if (is_array($items)) {
        return count($items);
    } elseif (is_object($items)) {
        // Check if it's a query object that can be counted
        if (method_exists($items, 'count')) {
            return $items->count();
        }
        // If it's a single object, return 1
        return 1;
    }
    return 0;
}

// Helper function to check if items exist
function hasItems($items) {
    return safeCount($items) > 0;
}

// Load all related data
$participants = $model->participants ?: [];
$agendaItems = $model->agendaItems ?: [];
$minutes = $model->minutes;
$resolutions = $model->resolutions;
$actionItems = $model->actionItems ?: [];
$documents = Documents::find()
    ->where(['meeting_id' => $model->id])
    ->orderBy(['created_at' => SORT_DESC])
    ->all();

// Check if all sections have data
$hasAllData = hasItems($participants) && hasItems($agendaItems) && 
              hasItems($minutes) && hasItems($resolutions) && hasItems($actionItems);

$css = <<<CSS
/* Import create view styles */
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

/* Consistent with meeting index styles */
.meeting-view h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.meeting-view .fa-calendar-alt {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.meeting-view .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.meeting-view .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

.meeting-view .btn.btn-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.meeting-view .btn.btn-danger {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.meeting-view .btn.btn-outline-secondary {
    border-color: #6c757d !important;
    color: #6c757d !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.meeting-view .btn.btn-outline-secondary:hover {
    background-color: #6c757d !important;
    color: #fff !important;
}

/* Ensure button icons are white */
.meeting-view .btn.btn-primary i,
.meeting-view .btn.btn-success i,
.meeting-view .btn.btn-danger i {
    color: #fff !important;
}

.meeting-view .btn.btn-outline-secondary i {
    color: #6c757d !important;
}

.meeting-view .btn.btn-outline-secondary:hover i {
    color: #fff !important;
}

/* Action icons */
.meeting-view .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.meeting-view .action-icon:hover {
    color: #155ab6 !important;
}

/* Card wrapper - Full width */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
    width: 100%;
    margin: 0;
}

/* Make the entire view full width */
.meeting-view {
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
}

/* Custom styles for the meeting view */
.completion-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-left: 10px;
}

.completion-badge.complete {
    background-color: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid #28a745;
}

.completion-badge.incomplete {
    background-color: rgba(255, 193, 7, 0.1);
    color: #ffc107;
    border: 1px solid #ffc107;
}

/* Tabs styling - Full width */
.nav-tabs {
    border-bottom: 1px solid #dee2e6;
    margin-top: 1.5rem;
    display: flex;
    width: 100%;
    flex-wrap: nowrap;
    overflow-x: auto;
    white-space: nowrap;
}

.nav-tabs::-webkit-scrollbar {
    height: 4px;
}

.nav-tabs::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.nav-tabs::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.nav-tabs .nav-link {
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
    color: #495057;
    font-weight: 500;
    padding: 0.5rem 1rem;
    transition: all 0.2s;
    white-space: nowrap;
}

.nav-tabs .nav-link i {
    margin-right: 5px;
}

.nav-tabs .nav-link.has-data::after {
    content: '✓';
    margin-left: 5px;
    color: #28a745;
    font-size: 0.8rem;
}

.nav-tabs .nav-link:hover {
    border-color: #e9ecef #e9ecef #dee2e6;
}

.nav-tabs .nav-link.active {
    color: #495057;
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
}

/* Tab content - Full width */
.tab-content {
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 0.25rem 0.25rem;
    padding: 1.5rem;
    width: 100%;
    margin-top: -1px;
}

/* Status messages */
.status-message {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
    max-width: 400px;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Loading overlay */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    display: none;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 5px solid #f3f3f3;
    border-top-color: #1a73e8;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.loading-text {
    margin-top: 1rem;
    color: #1a73e8;
    font-weight: 500;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Badge styling */
.badge {
    font-size: 85%;
    font-weight: 600;
    padding: 0.25em 0.6em;
}

/* Table styling - Full width */
.table {
    width: 100%;
    margin-bottom: 1rem;
    color: #212529;
    table-layout: auto;
}

.table th {
    border-top: none;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    text-align: left;
    white-space: nowrap;
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #dee2e6;
    word-wrap: break-word;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,.02);
}

/* Fix for action buttons in the header */
.meeting-view .float-right {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

/* Remove any container padding that might be centering content */
.container, .container-fluid {
    padding-left: 0 !important;
    padding-right: 0 !important;
    max-width: 100% !important;
}

/* Make sure the content area uses full width */
.content-wrapper, .content {
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* Modal styling */
.modal-header.bg-primary {
    background-color: #1a73e8 !important;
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
    .meeting-view .float-right {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        margin-top: 10px;
    }
    
    .meeting-view .float-right .btn {
        width: 100%;
        margin-bottom: 5px;
        justify-content: center;
    }
    
    .nav-tabs {
        flex-wrap: wrap;
        overflow-x: visible;
    }
    
    .nav-tabs .nav-item {
        flex: 0 0 50%;
        max-width: 50%;
    }
    
    .nav-tabs .nav-link {
        text-align: center;
        padding: 0.5rem 0.25rem;
        font-size: 0.8rem;
    }
    
    .tab-content {
        padding: 1rem;
    }
    
    .completion-badge {
        display: block;
        margin-left: 0;
        margin-top: 5px;
        text-align: center;
    }
    
    .form-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}

@media (max-width: 576px) {
    .nav-tabs .nav-item {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .shadow-card {
        padding: 0.75rem 1rem;
    }
    
    .table {
        display: block;
        overflow-x: auto;
    }
}

/* Ensure all content inside uses full width */
.meeting-view > .row,
.meeting-view > .row > .col {
    padding-left: 0;
    padding-right: 0;
    margin-left: 0;
    margin-right: 0;
}

/* Remove any bootstrap container constraints */
.meeting-view .container {
    max-width: 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}

/* Documents section styles - Separate from tabs */
.documents-section {
    margin-top: 2rem;
    border-top: 1px solid #dee2e6;
    padding-top: 1.5rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #495057;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #1a73e8;
}

.documents-container {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.document-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 12px;
    background-color: #fff;
    transition: all 0.3s;
}
.document-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-color: #1a73e8;
}
.document-icon {
    width: 40px;
    height: 40px;
    background-color: #e3f2fd;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1a73e8;
    font-size: 1.2rem;
}
.document-title {
    font-weight: 600;
    color: #0a0c0e;
    margin-bottom: 4px;
}
.document-meta {
    font-size: 0.85rem;
    color: #6b7280;
}
.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}
.status-published {
    background-color: #d1fae5;
    color: #065f46;
}
.status-draft {
    background-color: #fef3c7;
    color: #92400e;
}
.btn-sm-custom {
    font-size: 0.8rem;
    padding: 4px 10px;
    border-radius: 4px;
}
.no-documents {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}
.no-documents i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #dee2e6;
}
.documents-grid {
    display: grid;
    gap: 15px;
}
.document-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
@media (min-width: 992px) {
    .documents-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
CSS;
$this->registerCss($css);
?>

<div class="meeting-view">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <!-- Header with double line design from create view -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-calendar-alt"></i>
                </span>
                <?= Html::encode($this->title) ?>
                <span class="completion-badge <?= $hasAllData ? 'complete' : 'incomplete' ?>">
                    <i class="fas fa-<?= $hasAllData ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= $hasAllData ? 'Ready to Sync & Send' : 'Complete All Sections' ?>
                </span>
            </h4>

            <!-- Decorative double line from create view -->
            <hr class="double-line">

            <div class="row mb-3">
                <div class="col-md-8 col-sm-12">
                    <h5 style="font-weight: 600; color: #495057; margin-bottom: 0;">
                        <i class="fas fa-info-circle text-primary mr-2"></i>
                        Meeting Details
                    </h5>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="float-right">
                        <!-- Action Buttons -->
                        <?= Html::a('<i class="fa fa-arrow-left"></i>&nbsp;&nbsp;Back to List', ['index'], [
                            'class' => 'btn btn-outline-secondary btn-sm',
                        ]) ?>
                        <?= Html::a('<i class="fa fa-edit"></i>&nbsp;&nbsp;Update', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-primary btn-sm',
                        ]) ?>
                        <?= Html::a('<i class="fa fa-trash"></i>&nbsp;&nbsp;Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this meeting?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                </div>
            </div>

            <!-- Loading Overlay -->
            <div class="loading-overlay" id="loadingOverlay">
                <div class="loading-spinner"></div>
                <div class="loading-text" id="loadingText">Sending emails...</div>
            </div>

            <!-- Status Messages Container -->
            <div id="statusMessages"></div>

            <!-- Tabs Navigation -->
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <ul class="nav nav-tabs" id="meetingTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="details-tab" data-toggle="tab" href="#details">
                            <i class="fas fa-info-circle"></i> Details
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= hasItems($participants) ? 'has-data' : '' ?>" id="participants-tab" data-toggle="tab" href="#participants">
                            <i class="fas fa-users"></i> Participants (<?= safeCount($participants) ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= hasItems($agendaItems) ? 'has-data' : '' ?>" id="agenda-tab" data-toggle="tab" href="#agenda">
                            <i class="fas fa-list"></i> Agenda (<?= safeCount($agendaItems) ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= hasItems($minutes) ? 'has-data' : '' ?>" id="minutes-tab" data-toggle="tab" href="#minutes">
                            <i class="fas fa-file-alt"></i> Minutes (<?= safeCount($minutes) ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= hasItems($resolutions) ? 'has-data' : '' ?>" id="resolutions-tab" data-toggle="tab" href="#resolutions">
                            <i class="fas fa-gavel"></i> Resolutions (<?= safeCount($resolutions) ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= hasItems($actionItems) ? 'has-data' : '' ?>" id="actions-tab" data-toggle="tab" href="#actions">
                            <i class="fas fa-tasks"></i> Action Items (<?= safeCount($actionItems) ?>)
                        </a>
                    </li>
                </ul>
                
                <!-- Sync Calendar & Send Emails Button -->
                <div class="ml-2 mt-2">
                    <?php if ($hasAllData): ?>
                        <?= Html::a('<i class="fas fa-calendar-alt"></i> Sync & Send Emails', 
                            ['sync-to-calendar', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-success btn-sm',
                                'id' => 'syncAndSendBtn',
                                'data-toggle' => 'tooltip',
                                'title' => 'Sync to calendar and send emails to participants',
                                'onclick' => 'return showSyncLoading(this);'
                            ]
                        ) ?>
                    <?php else: ?>
                        <button type="button" class="btn btn-success btn-sm disabled" 
                                data-toggle="tooltip" 
                                title="Complete agenda and add participants to enable this feature">
                            <i class="fas fa-calendar-alt"></i> Sync & Send Emails
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="meetingTabsContent">
                <div class="tab-pane fade show active" id="details">
                    <?= $this->render('_details', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="participants">
                    <?= $this->render('_participants', [
                        'meeting' => $model,
                        'participants' => $participants
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="agenda">
                    <?= $this->render('_agenda', [
                        'meeting' => $model,
                        'agendaItems' => $agendaItems
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="minutes">
                    <?= $this::render('_minutes', [
                        'meeting' => $model,
                        'minutes' => $minutes
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="resolutions">
                    <?= $this->render('_resolutions', [
                        'meeting' => $model,
                        'resolutions' => $resolutions
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="actions">
                    <?= $this->render('_actions', [
                        'meeting' => $model,
                        'actionItems' => $actionItems
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Section  -->
    <div class="documents-section">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Section Header -->
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-file-alt"></i>
                        Meeting Documents
                        <span class="badge bg-primary"><?= count($documents) ?></span>
                    </h3>
                    <div>
                        <?= Html::a(
                            '<i class="fas fa-plus-circle mr-1"></i> Upload Document',
                            ['documents/upload-for-meeting', 'meeting_id' => $model->id],
                            ['class' => 'btn btn-primary btn-sm']
                        ) ?>
                        <?= Html::a(
                            '<i class="fas fa-external-link-alt mr-1"></i> Manage All',
                            ['documents/index', 'meeting_id' => $model->id],
                            ['class' => 'btn btn-outline-secondary btn-sm']
                        ) ?>
                    </div>
                </div>

                <!-- Documents Container -->
                <div class="documents-container">
                    <?php if (empty($documents)): ?>
                        <div class="no-documents">
                            <i class="fas fa-file-alt"></i>
                            <h5>No documents uploaded for this meeting yet</h5>
                            <p class="text-muted">Upload meeting-related documents like agendas, minutes, presentations, or reports</p>
                            <?= Html::a(
                                '<i class="fas fa-plus-circle mr-1"></i> Upload First Document',
                                ['documents/create', 'meeting_id' => $model->id],
                                ['class' => 'btn btn-primary']
                            ) ?>
                        </div>
                    <?php else: ?>
                        <div class="documents-grid">
                            <?php foreach ($documents as $doc): ?>
                                <div class="document-item">
                                    <div class="d-flex gap-3 align-items-start">
                                        <div class="document-icon">
                                            <?php 
                                            // Determine icon based on file type
                                            $fileExt = pathinfo($doc->file_name ?? '', PATHINFO_EXTENSION);
                                            $icon = 'fa-file';
                                            if (in_array(strtolower($fileExt), ['pdf'])) {
                                                $icon = 'fa-file-pdf';
                                            } elseif (in_array(strtolower($fileExt), ['doc', 'docx'])) {
                                                $icon = 'fa-file-word';
                                            } elseif (in_array(strtolower($fileExt), ['xls', 'xlsx'])) {
                                                $icon = 'fa-file-excel';
                                            } elseif (in_array(strtolower($fileExt), ['ppt', 'pptx'])) {
                                                $icon = 'fa-file-powerpoint';
                                            } elseif (in_array(strtolower($fileExt), ['jpg', 'jpeg', 'png', 'gif'])) {
                                                $icon = 'fa-file-image';
                                            } elseif (in_array(strtolower($fileExt), ['zip', 'rar', 'tar', 'gz'])) {
                                                $icon = 'fa-file-archive';
                                            }
                                            ?>
                                            <i class="fas <?= $icon ?>"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="document-title">
                                                <?= Html::encode($doc->title) ?>
                                                <?php if ($doc->status): ?>
                                                    <span class="status-badge status-<?= strtolower($doc->status) ?> ms-2">
                                                        <?= Html::encode(ucfirst($doc->status)) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="document-meta">
                                                <span><i class="fas fa-calendar mr-1"></i><?= Yii::$app->formatter->asDate($doc->created_at) ?></span>
                                                <span class="mx-3"><i class="fas fa-user mr-1"></i><?= Html::encode($doc->uploadedBy->username ?? 'Unknown') ?></span>
                                                <?php if ($doc->file_size): ?>
                                                    <span><i class="fas fa-file mr-1"></i><?= Yii::$app->formatter->asShortSize($doc->file_size) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($doc->description): ?>
                                                <div class="text-muted small mt-1">
                                                    <?= Html::encode(mb_substr($doc->description, 0, 120)) ?>
                                                    <?= mb_strlen($doc->description) > 120 ? '...' : '' ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="document-actions mt-3">
                                        <?= Html::a(
                                            '<i class="fas fa-eye mr-1"></i> View',
                                            ['documents/view', 'id' => $doc->id],
                                            ['class' => 'btn btn-outline-primary btn-sm', 'target' => '_blank']
                                        ) ?>
                                        <?= Html::a(
                                            '<i class="fas fa-download mr-1"></i> Download',
                                            ['documents/download', 'id' => $doc->id],
                                            ['class' => 'btn btn-outline-success btn-sm']
                                        ) ?>
                                        <?= Html::a(
                                            '<i class="fas fa-edit mr-1"></i> Edit',
                                            ['documents/update', 'id' => $doc->id],
                                            ['class' => 'btn btn-outline-warning btn-sm']
                                        ) ?>
                                        <?= Html::a(
                                            '<i class="fas fa-trash mr-1"></i> Delete',
                                            ['documents/delete', 'id' => $doc->id],
                                            [
                                                'class' => 'btn btn-outline-danger btn-sm',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to delete this document?',
                                                    'method' => 'post',
                                                ]
                                            ]
                                        ) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Document Statistics -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h6 class="text-muted mb-1">Total Files</h6>
                                        <h4 class="text-primary"><?= count($documents) ?></h4>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h6 class="text-muted mb-1">Total Size</h6>
                                        <h4 class="text-primary">
                                            <?php
                                            $totalSize = 0;
                                            foreach ($documents as $doc) {
                                                $totalSize += $doc->file_size ?? 0;
                                            }
                                            echo Yii::$app->formatter->asShortSize($totalSize);
                                            ?>
                                        </h4>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h6 class="text-muted mb-1">Last Upload</h6>
                                        <h4 class="text-primary">
                                            <?php 
                                            if (!empty($documents)) {
                                                echo Yii::$app->formatter->asDate($documents[0]->created_at);
                                            } else {
                                                echo 'Never';
                                            }
                                            ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Email Preview Modal -->
    <div class="modal fade" id="emailPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-envelope mr-2"></i>
                        Email Preview
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="emailPreviewContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmSendBtn">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Confirm & Send All
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for handling the sync and email functionality
$this->registerJs(<<<JS
$(document).ready(function() {
    // Tab activation
    $('#meetingTabs a').on('click', function (e) {
        e.preventDefault();
        $(this).tab('show');
        
        // Update completion status when tab changes
        updateCompletionStatus();
    });

    // Show sync loading function
    window.showSyncLoading = function(btn) {
        if (!confirm('This will send complete meeting summary emails to all participants with calendar integration. Continue?')) {
            return false;
        }

        var \$btn = $(btn);
        
        // Show loading state
        \$btn.prop('disabled', true);
        $('#loadingOverlay').show();
        $('#loadingText').text('Preparing and sending emails...');

        return true; // Allow form submission to continue
    };

    // Tab change handler to update completion status
    $('#meetingTabs a').on('shown.bs.tab', function(e) {
        updateCompletionStatus();
    });

    function updateCompletionStatus() {
        // Check if all required sections have data
        var allComplete = true;
        
        // Check each required section
        if ($('#participants-tab').text().includes('(0)')) {
            allComplete = false;
            $('#participants-tab').removeClass('has-data');
        } else {
            $('#participants-tab').addClass('has-data');
        }
        
        if ($('#agenda-tab').text().includes('(0)')) {
            allComplete = false;
            $('#agenda-tab').removeClass('has-data');
        } else {
            $('#agenda-tab').addClass('has-data');
        }
        
        // Update completion badge
        var \$badge = $('.completion-badge');
        if (allComplete) {
            \$badge.removeClass('incomplete').addClass('complete');
            \$badge.html('<i class="fas fa-check-circle"></i> Ready to Sync & Send');
            $('#syncAndSendBtn').removeClass('disabled').prop('disabled', false);
        } else {
            \$badge.removeClass('complete').addClass('incomplete');
            \$badge.html('<i class="fas fa-exclamation-circle"></i> Complete All Sections');
            $('#syncAndSendBtn').addClass('disabled').prop('disabled', true);
        }
    }

    // Initialize completion status
    updateCompletionStatus();
    
    // Helper function to show status messages
    window.showStatus = function(type, message) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        var alert = $('<div class="alert ' + alertClass + ' alert-dismissible fade show status-message" role="alert">' +
            '<i class="fas ' + icon + ' mr-2"></i>' +
            message +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span>' +
            '</button>' +
            '</div>');

        $('#statusMessages').html(alert);
        
        // Auto-remove after 5 seconds
        setTimeout(function() {
            alert.alert('close');
        }, 5000);
    };
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});
JS
);
?>