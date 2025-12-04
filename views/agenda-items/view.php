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

<div class="agenda-items-view">
    <div class="card shadow border-0">
        <div class="card-header bg-blue-gradient text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <i class="fas fa-list mr-2"></i>
                    Agenda Item Details
                </h4>
                <div>
                    <?= Html::a('<i class="fas fa-edit mr-1"></i> Edit', ['update', 'id' => $model->id], [
                        'class' => 'btn btn-light btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-trash mr-1"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm ml-2',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this agenda item?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-8">
                    <!-- Title Section (Always shown as it's required) -->
                    <div class="mb-4">
                        <h5 class="text-blue mb-3">
                            <i class="fas fa-heading mr-2"></i>Title
                        </h5>
                        <div class="bg-blue-light p-4 rounded-lg border border-blue-light">
                            <h4 class="mb-0"><?= Html::encode($model->title) ?></h4>
                        </div>
                    </div>

                    <!-- Description Section (Only if not empty) -->
                    <?php if (!empty(trim($model->description))): ?>
                    <div class="mb-4">
                        <h5 class="text-blue mb-3">
                            <i class="fas fa-align-left mr-2"></i>Description
                        </h5>
                        <div class="bg-blue-light p-4 rounded-lg border border-blue-light">
                            <div class="lead">
                                <?= nl2br(Html::encode($model->description)) ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Status and Priority (Always shown as they have default values) -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="bg-white p-3 rounded border">
                                <h6 class="text-blue mb-3">
                                    <i class="fas fa-info-circle mr-2"></i>Status
                                </h6>
                                <?php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'in_progress' => 'primary',
                                    'completed' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $statusColor = $statusColors[$model->status] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $statusColor ?> px-3 py-2">
                                    <?= ucfirst($model->status) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="bg-white p-3 rounded border">
                                <h6 class="text-blue mb-3">
                                    <i class="fas fa-flag mr-2"></i>Priority
                                </h6>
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
                                <span class="badge badge-<?= $priorityColor ?> px-3 py-2">
                                    <?= $priorityLabel ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned To (Only if assigned) -->
                    <?php if ($model->assigned_to): ?>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="bg-white p-3 rounded border">
                                <h6 class="text-blue mb-3">
                                    <i class="fas fa-user mr-2"></i>Assigned To
                                </h6>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-lg text-blue mr-3"></i>
                                    <div>
                                        <?php if ($model->assignedUser): ?>
                                            <strong><?= Html::encode($model->assignedUser->username) ?></strong>
                                        <?php else: ?>
                                            <strong>User #<?= $model->assigned_to ?></strong>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Timeline (Always shown) -->
                    <div class="bg-white p-3 rounded border mb-4">
                        <h6 class="text-blue mb-3">
                            <i class="fas fa-history mr-2"></i>Timeline
                        </h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Created</small>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-plus-circle text-blue mr-2"></i>
                                        <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at, 'short') : 'Not recorded' ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Last Updated</small>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-edit text-blue mr-2"></i>
                                        <?php if ($model->updated_at && $model->updated_at != $model->created_at): ?>
                                            <?= Yii::$app->formatter->asDatetime($model->updated_at, 'short') ?>
                                        <?php else: ?>
                                            Not updated yet
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Updated By</small>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-edit text-blue mr-2"></i>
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
                    <!-- Related Information (Always shown) -->
                    <div class="bg-white p-3 rounded border mb-4">
                        <h6 class="text-blue mb-3">
                            <i class="fas fa-link mr-2"></i>Related Information
                        </h6>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block">Meeting</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-blue mr-2"></i>
                                <div>
                                    <?php if ($model->meeting): ?>
                                        <strong><?= Html::a($model->meeting->title, ['/meetings/view', 'id' => $model->meeting_id], [
                                            'class' => 'text-blue'
                                        ]) ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <?= Yii::$app->formatter->asDate($model->meeting->start_time, 'short') ?>
                                        </small>
                                    <?php else: ?>
                                        Meeting #<?= $model->meeting_id ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block">Linked Action Items</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-tasks text-blue mr-2"></i>
                                <div>
                                    <strong><?= count($linkedActionItems) ?></strong>
                                    <br>
                                    <small class="text-muted">
                                        action item<?= count($linkedActionItems) !== 1 ? 's' : '' ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block">Resolutions</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-gavel text-blue mr-2"></i>
                                <div>
                                    <strong><?= count($model->resolutions) ?></strong>
                                    <br>
                                    <small class="text-muted">
                                        resolution<?= count($model->resolutions) !== 1 ? 's' : '' ?>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Created By (Always shown) -->
                        <div class="mb-3">
                            <small class="text-muted d-block">Created By</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-plus text-blue mr-2"></i>
                                <div>
                                    <?php if ($model->createdBy): ?>
                                        <strong><?= Html::encode($model->createdBy->username) ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted">User #<?= $model->created_by ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attachments (Only if exists) -->
                    <?php if (isset($model->attachments) && !empty($model->attachments)): ?>
                    <div class="bg-white p-3 rounded border mb-4">
                        <h6 class="text-blue mb-3">
                            <i class="fas fa-paperclip mr-2"></i>Supporting Documents
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($model->attachments as $attachment): ?>
                                <li class="mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-pdf text-danger mr-2"></i>
                                        <div class="flex-grow-1">
                                            <small><?= Html::encode($attachment->filename) ?></small>
                                        </div>
                                        <?= Html::a('<i class="fas fa-download"></i>', 
                                            ['download-attachment', 'id' => $attachment->id], 
                                            [
                                                'class' => 'btn btn-sm btn-outline-primary ml-2',
                                                'title' => 'Download'
                                            ]
                                        ) ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Quick Actions (Always shown) -->
                    <div class="bg-blue-light p-3 rounded border">
                        <h6 class="text-blue mb-3">
                            <i class="fas fa-bolt mr-2"></i>Quick Actions
                        </h6>
                        <div class="d-grid gap-2">
                            <?= Html::a('<i class="fas fa-tasks mr-2"></i> Create Action Item', 
                                ['action-items/create', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                                ['class' => 'btn btn-primary btn-sm']
                            ) ?>
                           <?= Html::a('<i class="fas fa-gavel mr-2"></i> Add Resolution', 
    ['resolutions/create', 'agenda_item_id' => $model->id, 'meeting_id' => $model->meeting_id], 
    ['class' => 'btn btn-success btn-sm']
) ?>
                            <?= Html::a('<i class="fas fa-print mr-2"></i> Print Details', '#', [
                                'class' => 'btn btn-outline-blue btn-sm',
                                'onclick' => 'window.print(); return false;'
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Action Items Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bg-white p-3 rounded border">
                        <h6 class="text-blue mb-3">
                            <i class="fas fa-tasks mr-2"></i>Action Items Linked to This Agenda Item
                        </h6>
                        <?php if (!empty($linkedActionItems)): ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th width="30%">Description</th>
                                            <th width="15%">Status</th>
                                            <th width="20%">Assigned To</th>
                                            <th width="15%">Due Date</th>
                                            <th width="20%">Actions</th>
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
                                            <td>
                                                <?= Html::a('<i class="fas fa-eye mr-1"></i> View', 
                                                    ['action-items/view', 'id' => $actionItem->id], 
                                                    ['class' => 'btn btn-outline-info btn-sm', 'title' => 'View']
                                                ) ?>
                                                <?= Html::a('<i class="fas fa-edit mr-1"></i> Edit', 
                                                    ['action-items/update', 'id' => $actionItem->id], 
                                                    ['class' => 'btn btn-outline-warning btn-sm', 'title' => 'Edit']
                                                ) ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state py-4">
                                <i class="fas fa-clipboard-list fa-2x mb-3"></i>
                                <p class="mb-0">No action items are directly linked to this agenda item.</p>
                                <p class="small text-muted mt-2">
                                    Click "Create Action Item" in the Quick Actions panel to add one.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-footer bg-white border-top py-3">
            <div class="d-flex justify-content-between align-items-center">
                <?= Html::a('<i class="fas fa-arrow-left mr-2"></i> Back to Meeting', 
                    ['/meetings/view', 'id' => $model->meeting_id], 
                    ['class' => 'btn btn-secondary']
                ) ?>
                
                <div>
                    <?= Html::a('<i class="fas fa-list mr-2"></i> All Agenda Items', 
                        ['agenda-items/index', 'meeting_id' => $model->meeting_id], 
                        ['class' => 'btn btn-outline-blue']
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.agenda-items-view {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
    min-height: 100vh;
    padding: 20px;
}

.card {
    border-radius: 10px;
    overflow: hidden;
}

.bg-blue-gradient {
    background: linear-gradient(135deg, #3498db 0%, #2c80b4 100%) !important;
    border-bottom: none;
}

.text-blue {
    color: #3498db !important;
}

.bg-blue-light {
    background-color: #f0f8ff !important;
    border-color: #d4e6f1 !important;
}

.border {
    border: 1px solid #dee2e6 !important;
}

.rounded-lg {
    border-radius: 8px !important;
}

.lead {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #2c3e50;
}

.badge-primary {
    background-color: #3498db !important;
}

.badge-success {
    background-color: #27ae60 !important;
}

.badge-warning {
    background-color: #f39c12 !important;
}

.badge-danger {
    background-color: #e74c3c !important;
}

.btn-outline-blue {
    color: #3498db;
    border-color: #3498db;
}

.btn-outline-blue:hover {
    background-color: #3498db;
    border-color: #3498db;
    color: white;
}

.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}

.table-sm th,
.table-sm td {
    padding: 0.5rem;
}

/* Empty state message */
.empty-state {
    text-align: center;
    padding: 30px;
    color: #6c757d;
    font-style: italic;
}

.empty-state i {
    font-size: 2rem;
    margin-bottom: 10px;
    color: #adb5bd;
}

@media print {
    .card-header, .card-footer, .btn, .bg-blue-light, .bg-blue-gradient {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-body {
        padding: 0 !important;
    }
    .agenda-items-view {
        background: white !important;
        padding: 0 !important;
    }
}
</style>