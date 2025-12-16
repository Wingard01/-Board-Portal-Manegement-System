<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaItems */
/* @var $existingActionItems \app\models\ActionItems[] */

// Filter action items to only show those linked to this agenda item
$linkedActionItems = array_filter($existingActionItems, function($actionItem) use ($model) {
    return $actionItem->agenda_item_id == $model->id;
});

$this->title = 'Agenda Item: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['/meetings/index']];
$this->params['breadcrumbs'][] = ['label' => 'Meeting #' . $model->meeting_id, 'url' => ['/meetings/view', 'id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = 'Agenda Item';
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
    
    /* Section styling */
    .section-card {
        background-color: #f8f9fa;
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
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 15px;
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
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f5f9ff;
        transform: translateY(-1px);
    }
    
    /* Empty state */
    .empty-state {
        padding: 3rem 0;
        text-align: center;
    }
    
    .empty-state i {
        color: #dee2e6;
    }
    
    /* Quick actions */
    .quick-actions {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
    }
    
    /* Action buttons */
    .action-buttons .btn {
        padding: 4px 8px;
        font-size: 0.85rem;
    }
    
    /* File display styling */
    .file-display {
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 15px;
    }
    
    .file-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .file-icon-large {
        font-size: 2rem;
        margin-right: 15px;
    }
    
    .file-details {
        flex-grow: 1;
    }
    
    .file-name {
        font-weight: 600;
        font-size: 1rem;
        color: #333;
        margin-bottom: 4px;
    }
    
    .file-meta {
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .file-actions {
        display: flex;
        gap: 5px;
    }
    
    /* Status badge colors */
    .badge-success { background-color: #28a745; }
    .badge-primary { background-color: #007bff; }
    .badge-warning { background-color: #ffc107; color: #212529; }
    .badge-secondary { background-color: #6c757d; }
    .badge-danger { background-color: #dc3545; }
    .badge-info { background-color: #17a2b8; }
    
    /* File icon colors */
    .text-danger { color: #dc3545 !important; }
    .text-primary { color: #007bff !important; }
    .text-success { color: #28a745 !important; }
    .text-warning { color: #ffc107 !important; }
    .text-info { color: #17a2b8 !important; }
    .text-secondary { color: #6c757d !important; }
</style>

<div class="agenda-items-view">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with list icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-list"></i>
                    </span>
                    Agenda Item Details
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Meeting Info -->
                <div class="alert alert-info mb-3">
                    <i class="fa fa-calendar-alt"></i> 
                    Meeting: <strong><?= Html::encode($model->meeting->title ?? 'Unknown Meeting') ?></strong> | 
                    <i class="fa fa-building"></i> 
                    Company: <strong><?= $model->meeting->company->name ?? 'Unknown Company' ?></strong>
                </div>

                <!-- Main Content -->
                <div class="row">
                    <div class="col-md-8">
                        <!-- Title Section -->
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-heading"></i> Title
                            </div>
                            <div class="info-box">
                                <h4 class="mb-0" style="color: #1a73e8;"><?= Html::encode($model->title) ?></h4>
                            </div>
                        </div>

                        <!-- Description Section -->
                        <?php if (!empty(trim($model->description))): ?>
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-align-left"></i> Description
                            </div>
                            <div class="info-box">
                                <div style="line-height: 1.6; white-space: pre-wrap;">
                                    <?= Html::encode($model->description) ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Status and Priority -->
                        <div class="section-card">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="section-title">
                                        <i class="fa fa-info-circle"></i> Status
                                    </div>
                                    <?php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'in_progress' => 'primary',
                                        'completed' => 'success',
                                        'deferred' => 'warning',
                                        'cancelled' => 'danger'
                                    ];
                                    $statusColor = $statusColors[$model->status] ?? 'secondary';
                                    ?>
                                    <div class="info-box">
                                        <span class="badge badge-<?= $statusColor ?> p-2">
                                            <?= ucfirst(str_replace('_', ' ', $model->status)) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="section-title">
                                        <i class="fa fa-flag"></i> Priority
                                    </div>
                                    <?php
                                    $priorityColors = [
                                        1 => 'success',
                                        2 => 'warning',
                                        3 => 'danger'
                                    ];
                                    $priorityColor = $priorityColors[$model->priority] ?? 'secondary';
                                    $priorityLabels = [
                                        1 => 'Low',
                                        2 => 'Medium', 
                                        3 => 'High'
                                    ];
                                    $priorityLabel = $priorityLabels[$model->priority] ?? 'Not set';
                                    ?>
                                    <div class="info-box">
                                        <span class="badge badge-<?= $priorityColor ?> p-2">
                                            <?= $priorityLabel ?> Priority
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- File Display Section -->
                        <?php if ($model->file_path && $model->fileExists()): ?>
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-paperclip"></i> Supporting Document
                            </div>
                            <div class="file-display">
                                <div class="file-header">
                                    <div class="file-icon-large">
                                        <i class="fas <?= $model->getFileIcon() ?>"></i>
                                    </div>
                                    <div class="file-details">
                                        <div class="file-name"><?= $model->getDisplayFileName() ?></div>
                                        <div class="file-meta">
                                            <i class="fa fa-file"></i> <?= strtoupper($model->getFileExtension()) ?> • 
                                            <i class="fa fa-hdd"></i> <?= $model->getFileSize() ?> • 
                                            <i class="fa fa-calendar"></i> <?= Yii::$app->formatter->asRelativeTime($model->updated_at) ?>
                                        </div>
                                    </div>
                                    <div class="file-actions">
                                        <?= Html::a('<i class="fa fa-eye"></i>', 
                                            $model->getFileUrl(), 
                                            [
                                                'class' => 'btn btn-outline-primary btn-sm',
                                                'title' => 'View File',
                                                'target' => '_blank'
                                            ]
                                        ) ?>
                                        <?= Html::a('<i class="fa fa-download"></i>', 
                                            ['download-file', 'id' => $model->id], 
                                            [
                                                'class' => 'btn btn-outline-success btn-sm',
                                                'title' => 'Download File'
                                            ]
                                        ) ?>
                                        <?= Html::a('<i class="fa fa-trash"></i>', 
                                            ['remove-file', 'id' => $model->id], 
                                            [
                                                'class' => 'btn btn-outline-danger btn-sm',
                                                'title' => 'Remove File',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to remove this file?',
                                                    'method' => 'post',
                                                ]
                                            ]
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Timeline -->
                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-history"></i> Timeline
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <div class="info-label">Created</div>
                                        <div class="info-value">
                                            <i class="fa fa-plus-circle text-primary me-1"></i>
                                            <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at, 'short') : 'Not recorded' ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <div class="info-label">Last Updated</div>
                                        <div class="info-value">
                                            <i class="fa fa-edit text-primary me-1"></i>
                                            <?php if ($model->updated_at && $model->updated_at != $model->created_at): ?>
                                                <?= Yii::$app->formatter->asDatetime($model->updated_at, 'short') ?>
                                            <?php else: ?>
                                                Not updated yet
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <div class="info-label">Updated By</div>
                                        <div class="info-value">
                                            <i class="fa fa-user-edit text-primary me-1"></i>
                                            <?php if ($model->updatedBy): ?>
                                                <?= Html::encode($model->updatedBy->username) ?>
                                            <?php else: ?>
                                                <span class="text-muted">Not recorded</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Related Information -->
                        <div class="quick-actions mb-3">
                            <div class="section-title">
                                <i class="fa fa-link"></i> Related Information
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">Meeting</div>
                                <div class="info-value">
                                    <i class="fa fa-calendar text-primary me-1"></i>
                                    <?php if ($model->meeting): ?>
                                        <strong><?= Html::a($model->meeting->title, ['/meetings/view', 'id' => $model->meeting_id], [
                                            'style' => 'color: #1a73e8;'
                                        ]) ?></strong>
                                    <?php else: ?>
                                        Meeting #<?= $model->meeting_id ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">Linked Action Items</div>
                                <div class="info-value">
                                    <i class="fa fa-tasks text-primary me-1"></i>
                                    <strong><?= count($linkedActionItems) ?></strong>
                                    action item<?= count($linkedActionItems) !== 1 ? 's' : '' ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="info-label">Resolutions</div>
                                <div class="info-value">
                                    <i class="fa fa-gavel text-primary me-1"></i>
                                    <strong><?= count($model->resolutions ?? []) ?></strong>
                                    resolution<?= count($model->resolutions ?? []) !== 1 ? 's' : '' ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Created By</div>
                                <div class="info-value">
                                    <i class="fa fa-user-plus text-primary me-1"></i>
                                    <?php if ($model->createdBy): ?>
                                        <strong><?= Html::encode($model->createdBy->username) ?></strong>
                                    <?php else: ?>
                                        User #<?= $model->created_by ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($model->presenter): ?>
                            <div class="mb-3">
                                <div class="info-label">Presenter</div>
                                <div class="info-value">
                                    <i class="fa fa-user-tie text-primary me-1"></i>
                                    <strong><?= Html::encode($model->presenter) ?></strong>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if ($model->estimated_duration): ?>
                            <div class="mb-3">
                                <div class="info-label">Estimated Duration</div>
                                <div class="info-value">
                                    <i class="fa fa-clock text-primary me-1"></i>
                                    <strong><?= $model->estimated_duration ?> minutes</strong>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="quick-actions">
                            <div class="section-title">
                                <i class="fa fa-bolt"></i> Quick Actions
                            </div>
                            <div class="d-grid gap-2">
                                <?= Html::a('<i class="fa fa-tasks me-2"></i> Create Action Item', 
                                    ['action-items/create', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                                    ['class' => 'btn btn-submit btn-sm']
                                ) ?>
                                <?= Html::a('<i class="fa fa-gavel me-2"></i> Add Resolution', 
                                    ['resolutions/create', 'agenda_item_id' => $model->id, 'meeting_id' => $model->meeting_id], 
                                    ['class' => 'btn btn-submit btn-sm']
                                ) ?>
                                <?php if ($model->file_path && $model->fileExists()): ?>
                                <?= Html::a('<i class="fa fa-download me-2"></i> Download File', 
                                    ['download-file', 'id' => $model->id], 
                                    ['class' => 'btn btn-outline-success btn-sm']
                                ) ?>
                                <?php endif; ?>
                                <?= Html::a('<i class="fa fa-print me-2"></i> Print Details', '#', [
                                    'class' => 'btn btn-cancel btn-sm',
                                    'onclick' => 'window.print(); return false;'
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Action Items -->
                <div class="section-card mt-3">
                    <div class="section-title">
                        <i class="fa fa-tasks"></i> Action Items Linked to This Agenda Item
                    </div>
                    <?php if (!empty($linkedActionItems)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="30%">Description</th>
                                        <th width="15%">Status</th>
                                        <th width="20%">Assigned To</th>
                                        <th width="15%">Due Date</th>
                                        <th width="20%" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($linkedActionItems as $actionItem): ?>
                                    <tr>
                                        <td><?= Html::encode($actionItem->description) ?></td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'in_progress' => 'primary',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$actionItem->status] ?? 'secondary';
                                            ?>
                                            <span class="badge badge-<?= $statusColor ?>">
                                                <?= ucfirst(str_replace('_', ' ', $actionItem->status)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($actionItem->assignedUser): ?>
                                                <?= Html::encode($actionItem->assignedUser->username) ?>
                                            <?php else: ?>
                                                <span class="text-muted">Not assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($actionItem->due_date): ?>
                                                <?= Yii::$app->formatter->asDate($actionItem->due_date, 'short') ?>
                                            <?php else: ?>
                                                <span class="text-muted">Not set</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center action-buttons">
                                            <div class="d-flex justify-content-center gap-1">
                                                <?= Html::a('<i class="fa fa-eye"></i>', 
                                                    ['action-items/view', 'id' => $actionItem->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-primary',
                                                        'title' => 'View',
                                                        'data-bs-toggle' => 'tooltip'
                                                    ]
                                                ) ?>
                                                <?= Html::a('<i class="fa fa-edit"></i>', 
                                                    ['action-items/update', 'id' => $actionItem->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-warning',
                                                        'title' => 'Edit',
                                                        'data-bs-toggle' => 'tooltip'
                                                    ]
                                                ) ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fa fa-clipboard-list fa-3x mb-3"></i>
                            <p class="mb-0">No action items are directly linked to this agenda item.</p>
                            <p class="small text-muted mt-2">
                                Click "Create Action Item" in the Quick Actions panel to add one.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Footer Actions -->
                <div class="form-actions mt-3">
                    <div>
                        <?= Html::a('<i class="fa fa-arrow-left"></i> Back to Meeting', 
                            ['/meetings/view', 'id' => $model->meeting_id], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fa fa-list"></i> All Agenda Items', 
                            ['agenda-items/index', 'meeting_id' => $model->meeting_id], 
                            ['class' => 'btn btn-outline-secondary']
                        ) ?>
                        <?= Html::a('<i class="fa fa-edit"></i> Edit', ['update', 'id' => $model->id], [
                            'class' => 'btn btn-outline-primary'
                        ]) ?>
                        <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-outline-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this agenda item?',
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
    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover'
    });
    
    // Add hover effect to table rows
    $('table tbody tr').hover(
        function() {
            $(this).css('box-shadow', '0 2px 4px rgba(0,0,0,0.1)');
        },
        function() {
            $(this).css('box-shadow', 'none');
        }
    );
    
    // Print styling
    $('[onclick*="window.print"]').on('click', function() {
        setTimeout(function() {
            $('.form-actions').show();
        }, 100);
    });
});
JS
);
?>