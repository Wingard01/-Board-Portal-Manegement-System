<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Resolutions */

$this->title = 'Resolution #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Resolutions', 'url' => ['index']];
if ($model->meeting_id) {
    $this->params['breadcrumbs'][] = ['label' => $model->meeting->title ?? 'Meeting', 'url' => ['meetings/view', 'id' => $model->meeting_id]];
}
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    /* Unified design styles */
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
    .form-header i { font-size: 1.1rem; color: rgb(10,12,14); }
    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }
    .icon-circle i { font-size: 10px; color: #000; }
    
    /* Button styles */
    .btn-submit {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    .btn-outline-danger {
        border-color: #dc3545;
        color: #dc3545;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    /* Alert styling */
    .alert-info {
        background-color: #e7f1ff;
        border-color: #c2d9ff;
        color: #0a53be;
        padding: 12px 15px;
    }
    
    .alert-light {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
    }
    
    /* Badge styling */
    .badge {
        font-size: 0.85em;
        padding: 4px 8px;
        border-radius: 4px;
    }
    
    .badge.bg-primary {
        background-color: #1a73e8 !important;
    }
    
    .badge.bg-success {
        background-color: #28a745 !important;
    }
    
    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000;
    }
    
    .badge.bg-danger {
        background-color: #dc3545 !important;
    }
    
    .badge.bg-info {
        background-color: #17a2b8 !important;
    }
    
    /* Section styling */
    .section-card {
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a73e8;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .section-title i {
        color: #1a73e8;
    }
    
    /* Info box styling */
    .info-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 10px;
    }
    
    .info-label {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 4px;
    }
    
    .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #343a40;
    }
    
    /* Table styling */
    .table-borderless th,
    .table-borderless td {
        border: none !important;
        padding: 8px 4px;
        vertical-align: top;
    }
    
    .table-borderless th {
        font-weight: 600;
        color: #495057;
        width: 30%;
    }
    
    /* File attachment styling */
    .file-attachment-item {
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 10px;
        transition: all 0.2s ease;
    }
    
    .file-attachment-item:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Status badge styling */
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    .status-in-progress {
        background-color: #cce5ff;
        color: #004085;
        border: 1px solid #b8daff;
    }
    
    .status-completed {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    /* Priority badge styling */
    .priority-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .priority-normal {
        background-color: #e3f2fd;
        color: #1a73e8;
        border: 1px solid #bbdefb;
    }
    
    .priority-urgent {
        background-color: #ffebee;
        color: #dc3545;
        border: 1px solid #ffcdd2;
    }
    
    /* Form actions */
    .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 10px;
    }
    
    /* Avatar styling */
    .avatar-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
        background-color: #1a73e8;
        margin-right: 8px;
    }
    
    /* Resolution text styling */
    .resolution-text-content {
        line-height: 1.6;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    
    /* File download buttons */
    .file-download-buttons {
        display: flex;
        gap: 5px;
    }
    
    /* Print styles */
    @media print {
        .form-actions, .btn, .no-print {
            display: none !important;
        }
        
        .section-card {
            border: 1px solid #ddd !important;
            page-break-inside: avoid;
        }
        
        .file-attachment-item {
            border: 1px solid #ddd !important;
        }
    }
</style>

<div class="resolutions-view">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with file contract icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-file-contract"></i>
                    </span>
                    Resolution Details
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Meeting Info -->
                <div class="alert alert-info mb-3">
                    <i class="fa fa-calendar-alt"></i> 
                    Meeting: <strong><?= $model->meeting ? Html::encode($model->meeting->title) : 'Meeting #' . $model->meeting_id ?></strong> | 
                    <i class="fa fa-building"></i> 
                    Company: <strong><?= $model->meeting && $model->meeting->company ? Html::encode($model->meeting->company->name) : 'Company #' . ($model->company_id ?? 'N/A') ?></strong>
                </div>

                <!-- Main Content -->
                <div class="row">
                    <div class="col-md-8">
                        <!-- Resolution Details -->
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-info-circle"></i> Resolution Details
                            </div>
                            
                            <div class="info-box">
                                <div class="info-label">Resolution Text</div>
                                <div class="info-value resolution-text-content">
                                    <?= nl2br(Html::encode($model->resolution_text)) ?>
                                </div>
                            </div>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <?php
                                        $status = strtolower($model->status);
                                        $statusConfig = [
                                            'proposed' => ['class' => 'status-pending', 'label' => 'Proposed'],
                                            'approved' => ['class' => 'status-completed', 'label' => 'Approved'],
                                            'rejected' => ['class' => 'status-cancelled', 'label' => 'Rejected']
                                        ];
                                        $config = $statusConfig[$status] ?? ['class' => 'status-pending', 'label' => ucfirst($status)];
                                        ?>
                                        <span class="status-badge <?= $config['class'] ?>">
                                            <?= $config['label'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Priority:</th>
                                    <td>
                                        <?php
                                        $priority = $model->priority ?? 1;
                                        $priorityConfig = [
                                            1 => ['class' => 'priority-normal', 'label' => 'Normal'],
                                            2 => ['class' => 'priority-urgent', 'label' => 'Urgent']
                                        ];
                                        $priorityInfo = $priorityConfig[$priority] ?? ['class' => 'priority-normal', 'label' => 'Normal'];
                                        ?>
                                        <span class="priority-badge <?= $priorityInfo['class'] ?>">
                                            <?= $priorityInfo['label'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Resolution Date:</th>
                                    <td>
                                        <?= $model->resolution_date ? Yii::$app->formatter->asDate($model->resolution_date, 'medium') : '<span class="text-muted">Not set</span>' ?>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- File Attachments -->
                        <?php
                        // Check for file attachments safely
                        $hasAttachment = false;
                        $attachmentValue = null;
                        
                        // Method 1: Check using property_exists
                        if (property_exists($model, 'attachment_path')) {
                            $attachmentValue = $model->attachment_path;
                            $hasAttachment = !empty($attachmentValue);
                        }
                        // Method 2: Check if it's in the model's attributes array
                        elseif (isset($model->attributes) && is_array($model->attributes)) {
                            // Try to find any field that might contain file paths
                            $possibleFields = ['attachment_path', 'file_path', 'document_path', 'attachment', 'file'];
                            foreach ($possibleFields as $field) {
                                if (isset($model->attributes[$field]) && !empty($model->attributes[$field])) {
                                    $attachmentValue = $model->attributes[$field];
                                    $hasAttachment = true;
                                    break;
                                }
                            }
                        }
                        
                        if ($hasAttachment): ?>
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-paperclip"></i> File Attachments
                            </div>
                            <?php
                            // Handle both single file string and array of files
                            $attachments = is_array($attachmentValue) ? $attachmentValue : [$attachmentValue];
                            $hasValidAttachments = false;
                            
                            foreach ($attachments as $attachment):
                                if (!empty($attachment)):
                                    $hasValidAttachments = true;
                                    $fileName = basename($attachment);
                                    $filePath = Yii::getAlias('@web/' . $attachment);
                                    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                    
                                    // Get file icon based on extension
                                    $fileIcons = [
                                        'pdf' => 'fa fa-file-pdf text-danger',
                                        'doc' => 'fa fa-file-word text-primary',
                                        'docx' => 'fa fa-file-word text-primary',
                                        'xls' => 'fa fa-file-excel text-success',
                                        'xlsx' => 'fa fa-file-excel text-success',
                                        'ppt' => 'fa fa-file-powerpoint text-warning',
                                        'pptx' => 'fa fa-file-powerpoint text-warning',
                                        'jpg' => 'fa fa-file-image text-info',
                                        'jpeg' => 'fa fa-file-image text-info',
                                        'png' => 'fa fa-file-image text-info',
                                        'zip' => 'fa fa-file-archive text-secondary',
                                        'rar' => 'fa fa-file-archive text-secondary',
                                        'txt' => 'fa fa-file-alt text-dark',
                                        'csv' => 'fa fa-file-csv text-success'
                                    ];
                                    $fileIcon = $fileIcons[$fileExt] ?? 'fa fa-file text-secondary';
                            ?>
                            <div class="file-attachment-item">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="<?= $fileIcon ?> fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold"><?= Html::encode($fileName) ?></div>
                                    </div>
                                    <div class="file-download-buttons">
                                        <?php
                                        $fullPath = Yii::getAlias('@webroot/' . $attachment);
                                        if (file_exists($fullPath)): ?>
                                            <?= Html::a('<i class="fa fa-download"></i>', $filePath, [
                                                'class' => 'btn btn-sm btn-outline-primary',
                                                'title' => 'Download',
                                                'download' => $fileName,
                                                'target' => '_blank'
                                            ]) ?>
                                            <?= Html::a('<i class="fa fa-eye"></i>', $filePath, [
                                                'class' => 'btn btn-sm btn-outline-info ms-1',
                                                'title' => 'View',
                                                'target' => '_blank'
                                            ]) ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning">File missing</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                                endif;
                            endforeach;
                            
                            if (!$hasValidAttachments): ?>
                            <div class="alert alert-warning mt-2">
                                <i class="fa fa-exclamation-triangle"></i> No valid attachments found.
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-paperclip"></i> File Attachments
                            </div>
                            <div class="alert alert-light">
                                <i class="fa fa-info-circle"></i> No files attached to this resolution.
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Related Information -->
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-link"></i> Related Information
                            </div>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Meeting:</th>
                                    <td>
                                        <?php if ($model->meeting): ?>
                                            <?= Html::a(Html::encode($model->meeting->title), ['meetings/view', 'id' => $model->meeting_id], [
                                                'style' => 'color: #1a73e8;'
                                            ]) ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fa fa-calendar-alt"></i>
                                                <?= Yii::$app->formatter->asDate($model->meeting->start_time ?? null) ?>
                                            </small>
                                        <?php else: ?>
                                            Meeting #<?= $model->meeting_id ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Agenda Item:</th>
                                    <td>
                                        <?php if ($model->agendaItem): ?>
                                            <?= Html::encode($model->agendaItem->title) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not linked to agenda</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Approved By:</th>
                                    <td>
                                        <?php if ($model->approvedBy): ?>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle">
                                                    <?= strtoupper(substr($model->approvedBy->username, 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <?= Html::encode($model->approvedBy->username) ?>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Not approved yet</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Approval Date:</th>
                                    <td>
                                        <?php 
                                        // Check if we should use resolution_date or another field for approval date
                                        // Based on your create form, you only have resolution_date
                                        // If status is "approved", show resolution_date as approval date
                                        if (strtolower($model->status) === 'approved' && $model->resolution_date): ?>
                                            <?= Yii::$app->formatter->asDate($model->resolution_date, 'short') ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not approved</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                                                <!-- Audit Information -->
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-history"></i> Audit Information
                            </div>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Created:</th>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fa fa-plus-circle text-primary me-2"></i>
                                            <?= Yii::$app->formatter->asDatetime($model->created_at, 'short') ?>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fa fa-edit text-primary me-2"></i>
                                            <?= $model->updated_at && $model->updated_at != $model->created_at ? Yii::$app->formatter->asDatetime($model->updated_at, 'short') : '<span class="text-muted">Not updated yet</span>' ?>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created By:</th>
                                    <td>
                                        <?php 
                                        // Safely check for createdBy relationship
                                        if (property_exists($model, 'createdBy') && $model->createdBy): ?>
                                            <div class="d-flex align-items-center">
                                                <i class="fa fa-user-plus text-primary me-2"></i>
                                                <?= Html::encode($model->createdBy->username) ?>
                                            </div>
                                        <?php elseif ($model->created_by): ?>
                                            <span class="text-muted">User #<?= $model->created_by ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">Not recorded</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Updated By:</th>
                                    <td>
                                        <?php 
                                        // Safely check for updated_by field and relationship
                                        if ($model->updated_by):
                                            if (property_exists($model, 'updatedBy') && $model->updatedBy): ?>
                                                <div class="d-flex align-items-center">
                                                    <i class="fa fa-user-edit text-primary me-2"></i>
                                                    <?= Html::encode($model->updatedBy->username) ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">User #<?= $model->updated_by ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not recorded</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <div>
                        <?= Html::a('<i class="fa fa-arrow-left"></i> Back to Resolutions', 
                            ['index', 'meeting_id' => $model->meeting_id], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fa fa-print"></i> Print', '#', [
                            'class' => 'btn btn-cancel',
                            'onclick' => 'window.print(); return false;'
                        ]) ?>
                        <?= Html::a('<i class="fa fa-edit"></i> Edit', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-submit'
                        ]) ?>
                        <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-outline-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this resolution?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // Add hover effect to table rows
    $('table tbody tr').hover(
        function() {
            $(this).css('background-color', '#f5f9ff');
        },
        function() {
            $(this).css('background-color', '');
        }
    );
    
    // Print styles
    $('.btn-cancel[onclick*="window.print"]').on('click', function() {
        setTimeout(function() {
            $('.form-actions').show();
        }, 100);
    });
    
    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover'
    });
});
JS
);
?>