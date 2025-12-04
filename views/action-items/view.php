<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\ActionItems */

$this->title = 'Action Item #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Action Items', 'url' => ['index', 'meeting_id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="action-items-view">

    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <i class="fas fa-tasks mr-2"></i>
                    Action Item #<?= $model->id ?>
                </h4>
                <div>
                    <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-light btn-sm']) ?>
                    <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm ml-2',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this item?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-info-circle text-primary mr-2"></i>Action Item Details</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Description:</th>
                                    <td>
                                        <div class="bg-light p-2 rounded">
                                            <?= nl2br(Html::encode($model->description)) ?>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'in_progress' => 'info',
                                            'completed' => 'success'
                                        ];
                                        $statusColor = $statusColors[$model->status] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?= $statusColor ?>">
                                            <?= ucfirst(str_replace('_', ' ', $model->status)) ?>
                                        </span>
                                        
                                        <?php 
                                        // Check if overdue
                                        $isOverdue = false;
                                        if ($model->due_date && $model->status !== 'completed') {
                                            $isOverdue = strtotime($model->due_date) < time();
                                        }
                                        
                                        if ($isOverdue): ?>
                                            <span class="badge badge-danger ml-1">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                Overdue
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Due Date:</th>
                                    <td>
                                        <?php if ($model->due_date): ?>
                                            <?= Yii::$app->formatter->asDate($model->due_date) ?>
                                            <?php if ($isOverdue): ?>
                                                <br><small class="text-danger">
                                                    <i class="fas fa-exclamation-circle"></i> 
                                                    <?= floor((time() - strtotime($model->due_date)) / (60 * 60 * 24)) ?> days overdue
                                                </small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not set</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Attachments Section - SAFE VERSION -->
                    <?php
                    // Check if attachment_path property exists and has value SAFELY
                    $hasAttachment = false;
                    $attachmentValue = null;
                    
                    // Method 1: Check using property_exists (won't throw error)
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
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-paperclip text-primary mr-2"></i>Attachments</h5>
                        </div>
                        <div class="card-body">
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
                                        'pdf' => 'fas fa-file-pdf text-danger',
                                        'doc' => 'fas fa-file-word text-primary',
                                        'docx' => 'fas fa-file-word text-primary',
                                        'xls' => 'fas fa-file-excel text-success',
                                        'xlsx' => 'fas fa-file-excel text-success',
                                        'ppt' => 'fas fa-file-powerpoint text-warning',
                                        'pptx' => 'fas fa-file-powerpoint text-warning',
                                        'jpg' => 'fas fa-file-image text-info',
                                        'jpeg' => 'fas fa-file-image text-info',
                                        'png' => 'fas fa-file-image text-info',
                                        'zip' => 'fas fa-file-archive text-secondary',
                                        'rar' => 'fas fa-file-archive text-secondary',
                                        'txt' => 'fas fa-file-alt text-dark',
                                        'csv' => 'fas fa-file-csv text-success'
                                    ];
                                    $fileIcon = $fileIcons[$fileExt] ?? 'fas fa-file text-secondary';
                                    
                                    // Get file size if file exists
                                    $fullPath = Yii::getAlias('@webroot/' . $attachment);
                                    $formattedSize = '';
                                    if (file_exists($fullPath)) {
                                        $fileSize = filesize($fullPath);
                                        if ($fileSize >= 1073741824) {
                                            $formattedSize = number_format($fileSize / 1073741824, 2) . ' GB';
                                        } elseif ($fileSize >= 1048576) {
                                            $formattedSize = number_format($fileSize / 1048576, 2) . ' MB';
                                        } elseif ($fileSize >= 1024) {
                                            $formattedSize = number_format($fileSize / 1024, 2) . ' KB';
                                        } else {
                                            $formattedSize = $fileSize . ' bytes';
                                        }
                                    } else {
                                        $formattedSize = 'File not found on server';
                                    }
                            ?>
                            <div class="file-attachment-item mb-2 p-2 border rounded">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="<?= $fileIcon ?> fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="font-weight-bold"><?= Html::encode($fileName) ?></div>
                                        <div class="text-muted small"><?= $formattedSize ?></div>
                                    </div>
                                    <div class="ml-2">
                                        <?php if (file_exists($fullPath)): ?>
                                            <?= Html::a('<i class="fas fa-download"></i>', $filePath, [
                                                'class' => 'btn btn-sm btn-outline-primary',
                                                'title' => 'Download',
                                                'download' => $fileName,
                                                'target' => '_blank'
                                            ]) ?>
                                            <?= Html::a('<i class="fas fa-eye"></i>', $filePath, [
                                                'class' => 'btn btn-sm btn-outline-info ml-1',
                                                'title' => 'View',
                                                'target' => '_blank'
                                            ]) ?>
                                        <?php else: ?>
                                            <span class="badge badge-warning">File missing</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                                endif;
                            endforeach;
                            
                            if (!$hasValidAttachments): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> No valid attachments found.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Debug information - uncomment to see what's happening -->
                    <?php /*
                    <div class="card mt-3">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-bug"></i> Debug Information</h6>
                        </div>
                        <div class="card-body">
                            <pre><?php 
                            echo "Model Class: " . get_class($model) . "\n";
                            echo "Has attachment_path property: " . (property_exists($model, 'attachment_path') ? 'Yes' : 'No') . "\n";
                            if (property_exists($model, 'attachment_path')) {
                                echo "attachment_path value: " . $model->attachment_path . "\n";
                            }
                            echo "\nModel attributes:\n";
                            print_r($model->attributes);
                            ?></pre>
                        </div>
                    </div>
                    */ ?>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-link text-primary mr-2"></i>Related Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Meeting:</th>
                                    <td>
                                        <?php if ($model->meeting): ?>
                                            <?= Html::a($model->meeting->title, ['meetings/view', 'id' => $model->meeting_id]) ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar-alt"></i>
                                                <?= Yii::$app->formatter->asDate($model->meeting->start_time) ?>
                                            </small>
                                        <?php else: ?>
                                            Meeting ID: <?= $model->meeting_id ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Company:</th>
                                    <td>
                                        <?php if ($model->company): ?>
                                            <?= $model->company->name ?>
                                        <?php else: ?>
                                            Company ID: <?= $model->company_id ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Assigned To:</th>
                                    <td>
                                        <?php if ($model->assignedUser): ?>
                                            <?= $model->assignedUser->username ?>
                                        <?php elseif ($model->assigned_to): ?>
                                            User ID: <?= $model->assigned_to ?>
                                        <?php else: ?>
                                            <span class="text-muted">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Agenda Item:</th>
                                    <td>
                                        <?php if ($model->agendaItem): ?>
                                            <?= $model->agendaItem->title ?>
                                        <?php elseif ($model->agenda_item_id): ?>
                                            Agenda Item ID: <?= $model->agenda_item_id ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not linked</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-history text-primary mr-2"></i>Audit Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%">Created:</th>
                                    <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></td>
                                </tr>
                                <tr>
                                    <th>Created By:</th>
                                    <td>
                                        <?php if ($model->createdBy): ?>
                                            <?= $model->createdBy->username ?>
                                        <?php else: ?>
                                            User ID: <?= $model->created_by ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-footer">
            <?= Html::a('<i class="fas fa-arrow-left mr-1"></i> Back to List', 
                Url::to(['/meetings/view', 'id' => $model->meeting_id]), 
                ['class' => 'btn btn-secondary']
            ) ?>
            <?= Html::a('<i class="fas fa-print mr-1"></i> Print', '#', [
                'class' => 'btn btn-outline-primary ml-2',
                'onclick' => 'window.print(); return false;'
            ]) ?>
        </div>
    </div>

</div>

<style>
.table-borderless th,
.table-borderless td {
    border: none !important;
    padding: 8px 4px;
}
.table-borderless th {
    font-weight: 600;
    color: #495057;
}
.card {
    border: 1px solid #dee2e6;
}
.card-header.bg-light {
    background-color: #f8f9fa !important;
    border-bottom: 1px solid #dee2e6;
}
.file-attachment-item {
    transition: all 0.3s ease;
}
.file-attachment-item:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
@media print {
    .card-header, .card-footer, .btn {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-body {
        padding: 0 !important;
    }
    .file-attachment-item {
        border: 1px solid #dee2e6 !important;
        page-break-inside: avoid;
    }
}
</style>