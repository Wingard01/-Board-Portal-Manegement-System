<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\AuditLog */

$this->title = 'Audit Log Details';
$this->params['breadcrumbs'][] = ['label' => 'Audit Logs', 'url' => ['index', 'company_id' => $model->company_id]];
$this->params['breadcrumbs'][] = $this->title;

$actions = \app\models\AuditLog::getActionLabels();
$entityTypes = \app\models\AuditLog::getEntityTypeLabels();
?>
<div class="audit-log-view">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title"><?= Html::encode($this->title) ?></h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered mb-0">
                                        <tr>
                                            <th style="width: 40%;">Date & Time</th>
                                            <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                                        </tr>
                                        <tr>
                                            <th>User</th>
                                            <td>
                                                <strong><?= Html::encode($model->user_name) ?></strong>
                                                <span class="badge badge-secondary ml-2"><?= Html::encode($model->user_role) ?></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Action</th>
                                            <td>
                                                <span class="badge badge-primary"><?= $actions[$model->action] ?? $model->action ?></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>IP Address</th>
                                            <td>
                                                <code><?= Html::encode($model->ip_address) ?></code>
                                                <?php if ($model->user_agent): ?>
                                                    <br>
                                                    <small class="text-muted"><?= Html::encode($model->user_agent) ?></small>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">Target Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered mb-0">
                                        <tr>
                                            <th style="width: 40%;">Entity Type</th>
                                            <td>
                                                <span class="badge badge-info"><?= $entityTypes[$model->entity_type] ?? $model->entity_type ?></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Entity Name</th>
                                            <td>
                                                <?php if ($model->entity_name): ?>
                                                    <strong><?= Html::encode($model->entity_name) ?></strong>
                                                    <?php if ($model->entity_id): ?>
                                                        <br>
                                                        <small class="text-muted">ID: <?= $model->entity_id ?></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                <?php if ($model->status === 'success'): ?>
                                                    <span class="badge badge-success">Success</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Failed</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Company</th>
                                            <td>
                                                <?php if ($model->company): ?>
                                                    <?= Html::encode($model->company->name ?? 'Company #' . $model->company_id) ?>
                                                <?php else: ?>
                                                    ID: <?= $model->company_id ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($model->error_message): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="card-title mb-0">Error Message</h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-danger mb-0">
                                        <i class="mdi mdi-alert-circle-outline mr-2"></i>
                                        <?= nl2br(Html::encode($model->error_message)) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($model->old_value || $model->new_value): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="card-title mb-0">Change Details</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <?php if ($model->old_value): ?>
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-header bg-danger text-white">
                                                    <h6 class="card-title mb-0">Old Value</h6>
                                                </div>
                                                <div class="card-body">
                                                    <?php
                                                    $oldValue = $model->old_value;
                                                    // Try to decode JSON
                                                    $decoded = json_decode($oldValue, true);
                                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                        echo '<pre class="mb-0" style="max-height: 300px; overflow-y: auto;">';
                                                        echo json_encode($decoded, JSON_PRETTY_PRINT);
                                                        echo '</pre>';
                                                    } else {
                                                        echo '<pre class="mb-0" style="max-height: 300px; overflow-y: auto;">';
                                                        echo Html::encode($oldValue);
                                                        echo '</pre>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($model->new_value): ?>
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="card-title mb-0">New Value</h6>
                                                </div>
                                                <div class="card-body">
                                                    <?php
                                                    $newValue = $model->new_value;
                                                    // Try to decode JSON
                                                    $decoded = json_decode($newValue, true);
                                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                        echo '<pre class="mb-0" style="max-height: 300px; overflow-y: auto;">';
                                                        echo json_encode($decoded, JSON_PRETTY_PRINT);
                                                        echo '</pre>';
                                                    } else {
                                                        echo '<pre class="mb-0" style="max-height: 300px; overflow-y: auto;">';
                                                        echo Html::encode($newValue);
                                                        echo '</pre>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($model->changes): ?>
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="card-title mb-0">Field Changes</h6>
                                                </div>
                                                <div class="card-body">
                                                    <?php
                                                    $changes = json_decode($model->changes, true);
                                                    if (is_array($changes) && !empty($changes)) {
                                                        echo '<table class="table table-bordered">';
                                                        echo '<thead>';
                                                        echo '<tr>';
                                                        echo '<th style="width: 30%;">Field</th>';
                                                        echo '<th style="width: 35%;">Old Value</th>';
                                                        echo '<th style="width: 35%;">New Value</th>';
                                                        echo '</tr>';
                                                        echo '</thead>';
                                                        echo '<tbody>';
                                                        
                                                        foreach ($changes as $field => $change) {
                                                            echo '<tr>';
                                                            echo '<td><strong>' . Html::encode($field) . '</strong></td>';
                                                            echo '<td class="text-danger">' . Html::encode($change['old'] ?? '') . '</td>';
                                                            echo '<td class="text-success">' . Html::encode($change['new'] ?? '') . '</td>';
                                                            echo '</tr>';
                                                        }
                                                        
                                                        echo '</tbody>';
                                                        echo '</table>';
                                                    } else {
                                                        echo '<pre class="mb-0" style="max-height: 300px; overflow-y: auto;">';
                                                        echo Html::encode($model->changes);
                                                        echo '</pre>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="text-center">
                                <?= Html::a('<i class="mdi mdi-arrow-left"></i> Back to Audit Logs', 
                                    ['index', 'company_id' => $model->company_id], 
                                    ['class' => 'btn btn-secondary']) ?>
                                    
                                <?php 
                                // Check if user is super admin
                                $isSuperAdmin = Yii::$app->user->identity && 
                                              method_exists(Yii::$app->user->identity, 'isSuperAdmin') && 
                                              Yii::$app->user->identity->isSuperAdmin();
                                
                                if ($isSuperAdmin): ?>
                                    <?= Html::a('<i class="mdi mdi-delete"></i> Delete', 
                                        ['delete', 'id' => $model->id], 
                                        [
                                            'class' => 'btn btn-danger ml-2',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this audit log? This action cannot be undone.',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerCss("
    pre {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 12px;
        font-size: 13px;
        line-height: 1.4;
    }
    
    .badge {
        font-size: 85%;
        padding: 4px 8px;
    }
    
    .table th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
");
?>