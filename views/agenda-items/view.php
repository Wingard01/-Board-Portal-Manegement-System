<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaItems */
/* @var $existingActionItems app\models\ActionItems[] */

$this->title = 'Agenda Item: ' . Html::encode($model->title);
$this->params['breadcrumbs'][] = ['label' => 'Agenda Items', 'url' => ['index', 'meeting_id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="agenda-items-view">
    <!-- Header Section -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="page-title">
                    <i class="fas fa-list-alt text-primary"></i>
                    Agenda Item Details
                </h1>
                <p class="page-subtitle text-muted">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Meeting: <?= Html::a($model->meeting->title, ['meetings/view', 'id' => $model->meeting_id]) ?>
                </p>
            </div>
            <div class="col-md-4 text-md-right">
                <?= Html::a('<i class="fas fa-edit mr-2"></i> Edit', 
                    ['update', 'id' => $model->id], 
                    ['class' => 'btn btn-primary']
                ) ?>
                <?= Html::a('<i class="fas fa-arrow-left mr-2"></i> Back', 
                    ['index', 'meeting_id' => $model->meeting_id], 
                    ['class' => 'btn btn-outline-secondary']
                ) ?>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Main Details -->
        <div class="col-lg-8">
            <!-- Main Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        Basic Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h3 class="agenda-title"><?= Html::encode($model->title) ?></h3>
                            <?php if ($model->description): ?>
                                <div class="agenda-description mt-3">
                                    <h6 class="text-muted mb-2">Description:</h6>
                                    <div class="p-3 bg-light rounded">
                                        <?= nl2br(Html::encode($model->description)) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <!-- Status Badge -->
                            <div class="text-right">
                                <?php
                                $statusColors = [
                                    'pending' => 'secondary',
                                    'in_progress' => 'info',
                                    'completed' => 'success'
                                ];
                                $statusColor = $statusColors[$model->status] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $statusColor ?> badge-lg p-3">
                                    <i class="fas fa-circle mr-1"></i>
                                    <?= ucfirst($model->status) ?>
                                </span>
                            </div>
                            
                            <!-- Priority Badge -->
                            <div class="mt-3">
                                <?php
                                $priorityColors = [
                                    1 => 'success',
                                    2 => 'warning',
                                    3 => 'danger'
                                ];
                                $priorityLabels = [
                                    1 => 'Low Priority',
                                    2 => 'Medium Priority',
                                    3 => 'High Priority'
                                ];
                                $priorityColor = $priorityColors[$model->priority] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $priorityColor ?> badge-lg p-3">
                                    <i class="fas fa-flag mr-1"></i>
                                    <?= $priorityLabels[$model->priority] ?? 'Not set' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Items Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-tasks text-primary mr-2"></i>
                        Action Items
                        <?php if ($model->actionItems): ?>
                            <span class="badge badge-primary"><?= count($model->actionItems) ?></span>
                        <?php endif; ?>
                    </h6>
                    <div class="action-item-options">
                        <!-- Button to trigger modal for linking existing action items -->
                        <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#linkActionItemModal">
                            <i class="fas fa-link mr-1"></i> Link Existing
                        </button>
                        <?= Html::a('<i class="fas fa-plus mr-1"></i> Create New', 
                            ['action-items/create', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                            ['class' => 'btn btn-sm btn-outline-primary ml-2']
                        ) ?>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($model->actionItems): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        <th>Assigned To</th>
                                        <th width="100">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($model->actionItems as $index => $actionItem): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <?= Html::a(
                                                    mb_strimwidth(Html::encode($actionItem->description), 0, 60, '...'),
                                                    ['action-items/view', 'id' => $actionItem->id],
                                                    ['class' => 'text-primary']
                                                ) ?>
                                            </td>
                                            <td>
                                                <?php
                                                $actionStatusColors = [
                                                    'pending' => 'warning',
                                                    'in_progress' => 'info',
                                                    'completed' => 'success'
                                                ];
                                                $actionStatusColor = $actionStatusColors[$actionItem->status] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $actionStatusColor ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $actionItem->status)) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($actionItem->due_date): ?>
                                                    <?= Yii::$app->formatter->asDate($actionItem->due_date) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Not set</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($actionItem->assigned_to && $actionItem->assignedUser): ?>
                                                    <?= Html::encode($actionItem->assignedUser->username) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Unassigned</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <?= Html::a('<i class="fas fa-eye"></i>', 
                                                        ['action-items/view', 'id' => $actionItem->id], 
                                                        ['class' => 'btn btn-outline-info', 'title' => 'View']
                                                    ) ?>
                                                    <?= Html::a('<i class="fas fa-unlink"></i>', 
                                                        ['unlink-action-item', 'id' => $model->id, 'action_item_id' => $actionItem->id], 
                                                        [
                                                            'class' => 'btn btn-outline-danger',
                                                            'title' => 'Unlink',
                                                            'data' => [
                                                                'confirm' => 'Are you sure you want to unlink this action item from this agenda item?',
                                                                'method' => 'post',
                                                            ]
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
                        <div class="text-center py-4">
                            <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No action items linked to this agenda item.</p>
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-info" data-toggle="modal" data-target="#linkActionItemModal">
                                    <i class="fas fa-link mr-1"></i> Link Existing Action Item
                                </button>
                                <?= Html::a('<i class="fas fa-plus mr-1"></i> Create New Action Item', 
                                    ['action-items/create', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                                    ['class' => 'btn btn-outline-primary ml-2']
                                ) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Resolutions Section -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-gavel text-primary mr-2"></i>
                        Resolutions
                        <?php if ($model->resolutions): ?>
                            <span class="badge badge-primary float-right"><?= count($model->resolutions) ?></span>
                        <?php endif; ?>
                    </h6>
                </div>
                <div class="card-body">
                    <?php if ($model->resolutions): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($model->resolutions as $resolution): ?>
                                <li class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <?= Html::a(
                                                mb_strimwidth(Html::encode($resolution->title), 0, 50, '...'),
                                                ['resolutions/view', 'id' => $resolution->id],
                                                ['class' => 'text-primary']
                                            ) ?>
                                            <br>
                                            <small class="text-muted">
                                                Status: 
                                                <span class="badge badge-<?= $resolution->status === 'approved' ? 'success' : 'warning' ?> badge-sm">
                                                    <?= ucfirst($resolution->status) ?>
                                                </span>
                                            </small>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No resolutions</p>
                    <?php endif; ?>
                    <div class="text-center mt-3">
                        <?= Html::a('<i class="fas fa-plus mr-1"></i> Add Resolution', 
                            ['resolutions/create', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                            ['class' => 'btn btn-sm btn-outline-primary']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Metadata -->
        <div class="col-lg-4">
            <!-- Meeting Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-calendar-alt text-primary mr-2"></i>
                        Meeting Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="meeting-info">
                        <p class="mb-2">
                            <strong>Meeting:</strong><br>
                            <?= Html::a($model->meeting->title, ['meetings/view', 'id' => $model->meeting_id], ['class' => 'text-primary']) ?>
                        </p>
                        <?php if ($model->meeting->start_time): ?>
                            <p class="mb-2">
                                <strong>Date:</strong><br>
                                <?= Yii::$app->formatter->asDate($model->meeting->start_time) ?>
                            </p>
                            <p class="mb-2">
                                <strong>Time:</strong><br>
                                <?= Yii::$app->formatter->asTime($model->meeting->start_time, 'short') ?>
                                <?php if ($model->meeting->end_time): ?>
                                    - <?= Yii::$app->formatter->asTime($model->meeting->end_time, 'short') ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <?php if ($model->meeting->location): ?>
                            <p class="mb-2">
                                <strong>Location:</strong><br>
                                <?= Html::encode($model->meeting->location) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Audit Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-history text-primary mr-2"></i>
                        Audit Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="audit-info">
                        <p class="mb-2">
                            <strong>Created:</strong><br>
                            <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                        </p>
                        <p class="mb-2">
                            <strong>Created By:</strong><br>
                            <?php 
                            try {
                                echo $model->createdBy ? 
                                    '<div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle text-muted mr-2"></i>
                                        <span>' . Html::encode($model->createdBy->username) . '</span>
                                    </div>' : 
                                    '<span class="text-muted">Not specified</span>';
                            } catch (\Exception $e) {
                                echo '<span class="text-muted">Not specified</span>';
                            }
                            ?>
                        </p>
                        <?php if ($model->updated_at && $model->updated_at != $model->created_at): ?>
                            <p class="mb-2">
                                <strong>Last Updated:</strong><br>
                                <?= Yii::$app->formatter->asDatetime($model->updated_at) ?>
                            </p>
                            <p class="mb-2">
                                <strong>Updated By:</strong><br>
                                <?php 
                                try {
                                    echo $model->updatedBy ? 
                                        '<div class="d-flex align-items-center">
                                            <i class="fas fa-user-edit text-muted mr-2"></i>
                                            <span>' . Html::encode($model->updatedBy->username) . '</span>
                                        </div>' : 
                                        '<span class="text-muted">Not specified</span>';
                                } catch (\Exception $e) {
                                    echo '<span class="text-muted">Not specified</span>';
                                }
                                ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt text-primary mr-2"></i>
                        Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= Html::a('<i class="fas fa-edit mr-2"></i> Edit Agenda Item', 
                            ['update', 'id' => $model->id], 
                            ['class' => 'btn btn-outline-primary btn-block']
                        ) ?>
                        <?= Html::a('<i class="fas fa-tasks mr-2"></i> View All Action Items', 
                            ['action-items/index', 'meeting_id' => $model->meeting_id], 
                            ['class' => 'btn btn-outline-success btn-block']
                        ) ?>
                        <?= Html::a('<i class="fas fa-gavel mr-2"></i> View Resolutions', 
                            ['resolutions/index', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                            ['class' => 'btn btn-outline-info btn-block']
                        ) ?>
                        <?= Html::a('<i class="fas fa-trash mr-2"></i> Delete', 
                            ['delete', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-outline-danger btn-block',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this agenda item?',
                                    'method' => 'post',
                                ]
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for linking existing action items -->
<div class="modal fade" id="linkActionItemModal" tabindex="-1" role="dialog" aria-labelledby="linkActionItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="linkActionItemModalLabel">
                    <i class="fas fa-link mr-2"></i>Link Existing Action Items
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php $form = \yii\widgets\ActiveForm::begin([
                'action' => ['link-action-items', 'id' => $model->id],
                'method' => 'post',
                'id' => 'linkActionItemForm'
            ]); ?>
            <div class="modal-body">
                <p class="text-muted">Select action items from this meeting to link to this agenda item:</p>
                
                <?php if (!empty($existingActionItems)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="30">
                                        <input type="checkbox" id="selectAllActionItems">
                                    </th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Assigned To</th>
                                    <th>Currently Linked To</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // Get IDs of action items already linked to this agenda item
                                $linkedActionItemIds = array_column($model->actionItems, 'id');
                                ?>
                                <?php foreach ($existingActionItems as $actionItem): ?>
                                    <tr>
                                        <td>
                                            <?php if ($actionItem->agenda_item_id == $model->id || $actionItem->agenda_item_id === null): ?>
                                                <input type="checkbox" 
                                                    name="action_item_ids[]" 
                                                    value="<?= $actionItem->id ?>"
                                                    class="action-item-checkbox"
                                                    <?= $actionItem->agenda_item_id == $model->id ? 'checked disabled' : '' ?>
                                                >
                                            <?php else: ?>
                                                <input type="checkbox" disabled title="Already linked to another agenda item">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= mb_strimwidth(Html::encode($actionItem->description), 0, 60, '...') ?>
                                            <?php if ($actionItem->agenda_item_id == $model->id): ?>
                                                <span class="badge badge-success badge-sm ml-1">Already linked</span>
                                            <?php elseif ($actionItem->agenda_item_id !== null): ?>
                                                <span class="badge badge-warning badge-sm ml-1">Linked to other</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $actionStatusColors = [
                                                'pending' => 'warning',
                                                'in_progress' => 'info',
                                                'completed' => 'success'
                                            ];
                                            $actionStatusColor = $actionStatusColors[$actionItem->status] ?? 'secondary';
                                            ?>
                                            <span class="badge badge-<?= $actionStatusColor ?>">
                                                <?= ucfirst(str_replace('_', ' ', $actionItem->status)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($actionItem->due_date): ?>
                                                <?= Yii::$app->formatter->asDate($actionItem->due_date) ?>
                                            <?php else: ?>
                                                <span class="text-muted">Not set</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($actionItem->assigned_to && $actionItem->assignedUser): ?>
                                                <?= Html::encode($actionItem->assignedUser->username) ?>
                                            <?php else: ?>
                                                <span class="text-muted">Unassigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($actionItem->agenda_item_id && $actionItem->agenda_item_id != $model->id): ?>
                                                <?php if ($actionItem->agendaItem): ?>
                                                    <small class="text-muted">
                                                        <?= Html::a(
                                                            mb_strimwidth(Html::encode($actionItem->agendaItem->title), 0, 30, '...'),
                                                            ['view', 'id' => $actionItem->agenda_item_id],
                                                            ['class' => 'text-warning', 'title' => 'View linked agenda item']
                                                        ) ?>
                                                    </small>
                                                <?php else: ?>
                                                    <span class="text-muted">Unknown agenda item</span>
                                                <?php endif; ?>
                                            <?php elseif ($actionItem->agenda_item_id == $model->id): ?>
                                                <span class="text-success"><small>This agenda item</small></span>
                                            <?php else: ?>
                                                <span class="text-muted">Not linked</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle mr-2"></i>
                        <small>
                            Note: Action items already linked to other agenda items cannot be linked to this one.
                            You can only link action items that are not linked or are already linked to this agenda item.
                        </small>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No existing action items found for this meeting.</p>
                        <p>Create a new action item first.</p>
                        <div class="mt-3">
                            <?= Html::a('<i class="fas fa-plus mr-1"></i> Create New Action Item', 
                                ['action-items/create', 'meeting_id' => $model->meeting_id, 'agenda_item_id' => $model->id], 
                                ['class' => 'btn btn-outline-primary']
                            ) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <?php if (!empty($existingActionItems)): ?>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-link mr-1"></i> Link Selected Action Items
                    </button>
                <?php endif; ?>
            </div>
            <?php \yii\widgets\ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// CSS Styles
$css = <<<CSS
.agenda-items-view {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
    min-height: 100vh;
    padding: 20px;
}

.page-header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
}

.page-title {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 5px;
}

.page-subtitle {
    font-size: 1rem;
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
}

.card-header {
    border-bottom: 1px solid #e3e6f0;
    border-radius: 10px 10px 0 0 !important;
}

.card-header.bg-primary {
    background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%) !important;
}

.agenda-title {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 20px;
}

.agenda-description {
    line-height: 1.6;
}

.badge-lg {
    font-size: 1rem;
    padding: 10px 15px;
    border-radius: 8px;
}

.badge-sm {
    font-size: 0.75rem;
    padding: 3px 8px;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #f1f1f1;
    padding: 12px 0;
}

.list-group-item:last-child {
    border-bottom: none;
}

.meeting-info p,
.audit-info p {
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px dashed #f1f1f1;
}

.meeting-info p:last-child,
.audit-info p:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.btn-block {
    margin-bottom: 8px;
}

.d-grid.gap-2 {
    gap: 10px;
}

.action-item-options {
    display: flex;
    align-items: center;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.modal-header.bg-primary {
    background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%) !important;
}

.action-item-checkbox:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .page-header {
        text-align: center;
    }
    
    .page-header .text-md-right {
        text-align: center !important;
        margin-top: 15px;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .action-item-options {
        flex-direction: column;
        width: 100%;
        margin-top: 10px;
    }
    
    .action-item-options .btn {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .modal-dialog {
        margin: 10px;
    }
    
    .modal-body .table-responsive {
        font-size: 0.85rem;
    }
}
CSS;

$this->registerCss($css);

// JavaScript for enhanced functionality
$js = <<<JS
$(document).ready(function() {
    // Select all action items checkbox (only enabled checkboxes)
    $('#selectAllActionItems').change(function() {
        var isChecked = $(this).prop('checked');
        $('.action-item-checkbox:not(:disabled)').prop('checked', isChecked);
        
        // Update select all checkbox state
        updateSelectAllCheckbox();
    });
    
    // Update select all checkbox when individual checkboxes change
    $('.action-item-checkbox').change(function() {
        updateSelectAllCheckbox();
    });
    
    function updateSelectAllCheckbox() {
        var totalEnabled = $('.action-item-checkbox:not(:disabled)').length;
        var checkedEnabled = $('.action-item-checkbox:not(:disabled):checked').length;
        
        if (checkedEnabled === 0) {
            $('#selectAllActionItems').prop('checked', false);
            $('#selectAllActionItems').prop('indeterminate', false);
        } else if (checkedEnabled === totalEnabled) {
            $('#selectAllActionItems').prop('checked', true);
            $('#selectAllActionItems').prop('indeterminate', false);
        } else {
            $('#selectAllActionItems').prop('checked', false);
            $('#selectAllActionItems').prop('indeterminate', true);
        }
    }
    
    // Initialize tooltips
    $('[title]').tooltip();
    
    // Handle form submission for linking action items
    $('#linkActionItemForm').submit(function(e) {
        var checkedItems = $('.action-item-checkbox:checked:not(:disabled)').length;
        if (checkedItems === 0) {
            e.preventDefault();
            alert('Please select at least one action item to link.');
            return false;
        }
        
        // Show loading state
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Linking...');
        submitBtn.prop('disabled', true);
    });
    
    // Initialize select all checkbox state
    updateSelectAllCheckbox();
});
JS;

$this->registerJs($js);
?>

<!-- Add Bootstrap JS for modal functionality -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Add Font Awesome if not already added -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">