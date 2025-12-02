<?php
use yii\helpers\Html;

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
                ['index', 'meeting_id' => $model->meeting_id], 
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
}
</style>