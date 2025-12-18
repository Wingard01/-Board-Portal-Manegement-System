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

// Register custom CSS
$this->registerCss("
    .page-header {
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0a0c0e;
        margin-bottom: 0;
    }
    .icon-circle {
        background: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .icon-circle i {
        font-size: 12px;
        color: #000;
    }
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin-top: 6px;
        position: relative;
    }
    .double-line::after {
        content: '';
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }
    .card-modern {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .info-card {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .info-card-header {
        background: #f8fafc;
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        font-size: 0.9rem;
        color: #334155;
    }
    .info-card-body {
        padding: 0;
    }
    .info-table {
        margin-bottom: 0;
        width: 100%;
    }
    .info-table tr {
        border-bottom: 1px solid #f1f5f9;
    }
    .info-table tr:last-child {
        border-bottom: none;
    }
    .info-table th {
        background: #f8fafc;
        font-weight: 600;
        font-size: 0.85rem;
        color: #475569;
        padding: 12px 16px;
        width: 40%;
        border-right: 1px solid #e5e7eb;
        vertical-align: middle;
    }
    .info-table td {
        padding: 12px 16px;
        color: #334155;
        font-size: 0.875rem;
        vertical-align: middle;
    }
    .badge-modern {
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: 500;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-primary-modern {
        background: #dbeafe;
        color: #1e40af;
    }
    .badge-success-modern {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-danger-modern {
        background: #fee2e2;
        color: #991b1b;
    }
    .badge-info-modern {
        background: #e0f2fe;
        color: #075985;
    }
    .badge-secondary-modern {
        background: #f1f5f9;
        color: #475569;
    }
    .code-block {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px 12px;
        font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
        font-size: 0.8rem;
        color: #1e293b;
    }
    .user-agent-text {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 6px;
        display: block;
    }
    .error-card {
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .error-card-header {
        background: #fee2e2;
        padding: 12px 16px;
        border-bottom: 1px solid #fecaca;
        font-weight: 600;
        font-size: 0.9rem;
        color: #991b1b;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .error-card-body {
        padding: 16px;
    }
    .error-message {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 6px;
        padding: 12px 16px;
        color: #991b1b;
        margin: 0;
        font-size: 0.875rem;
        line-height: 1.6;
    }
    .change-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        overflow: hidden;
        height: 100%;
    }
    .change-card-header-old {
        background: #fee2e2;
        padding: 10px 14px;
        border-bottom: 1px solid #fecaca;
        font-weight: 600;
        font-size: 0.85rem;
        color: #991b1b;
    }
    .change-card-header-new {
        background: #d1fae5;
        padding: 10px 14px;
        border-bottom: 1px solid #a7f3d0;
        font-weight: 600;
        font-size: 0.85rem;
        color: #065f46;
    }
    .change-card-body {
        padding: 14px;
    }
    .change-card-body pre {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 12px;
        font-size: 0.8rem;
        line-height: 1.5;
        margin: 0;
        max-height: 300px;
        overflow-y: auto;
        color: #1e293b;
    }
    .changes-table {
        width: 100%;
        margin: 0;
    }
    .changes-table thead th {
        background: #f1f5f9;
        font-weight: 600;
        font-size: 0.85rem;
        color: #475569;
        padding: 10px 12px;
        border-bottom: 2px solid #e2e8f0;
    }
    .changes-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.875rem;
        vertical-align: middle;
    }
    .changes-table tbody tr:last-child td {
        border-bottom: none;
    }
    .value-old {
        color: #dc2626;
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 0.85rem;
    }
    .value-new {
        color: #16a34a;
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 0.85rem;
    }
    .btn-modern {
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.875rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-secondary-modern {
        background: #f1f3f5;
        border: 1px solid #e5e7eb;
        color: #475569;
    }
    .btn-secondary-modern:hover {
        background: #e5e7eb;
        color: #334155;
    }
    .btn-danger-modern {
        background: #dc2626;
        border: none;
        color: #fff;
    }
    .btn-danger-modern:hover {
        background: #b91c1c;
        color: #fff;
    }
    .section-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: #0a0c0e;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
    }
");
?>

<div class="audit-log-view">
    <div class="row mb-3 align-items-center">
        <div class="col-md-12">
            <div class="page-header">
                <span class="icon-circle">
                    <i class="mdi mdi-file-document-outline"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </div>
        </div>
    </div>
    <hr class="double-line">

    <div class="row">
        <!-- Basic Information -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="info-card-header">
                    <i class="mdi mdi-information-outline"></i> Basic Information
                </div>
                <div class="info-card-body">
                    <table class="info-table">
                        <tr>
                            <th>Date & Time</th>
                            <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                        </tr>
                        <tr>
                            <th>User</th>
                            <td>
                                <strong><?= Html::encode($model->user_name) ?></strong>
                                <span class="badge-modern badge-secondary-modern ms-2"><?= Html::encode($model->user_role) ?></span>
                            </td>
                        </tr>
                        <tr>
                            <th>Action</th>
                            <td>
                                <span class="badge-modern badge-primary-modern">
                                    <i class="mdi mdi-flash"></i>
                                    <?= $actions[$model->action] ?? $model->action ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>IP Address</th>
                            <td>
                                <div class="code-block"><?= Html::encode($model->ip_address) ?></div>
                                <?php if ($model->user_agent): ?>
                                    <span class="user-agent-text"><?= Html::encode($model->user_agent) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Target Information -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="info-card-header">
                    <i class="mdi mdi-target"></i> Target Information
                </div>
                <div class="info-card-body">
                    <table class="info-table">
                        <tr>
                            <th>Entity Type</th>
                            <td>
                                <span class="badge-modern badge-info-modern">
                                    <i class="mdi mdi-cube-outline"></i>
                                    <?= $entityTypes[$model->entity_type] ?? $model->entity_type ?>
                                </span>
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
                                    <span class="badge-modern badge-success-modern">
                                        <i class="mdi mdi-check-circle"></i>
                                        Success
                                    </span>
                                <?php else: ?>
                                    <span class="badge-modern badge-danger-modern">
                                        <i class="mdi mdi-alert-circle"></i>
                                        Failed
                                    </span>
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
    <div class="row">
        <div class="col-12">
            <div class="error-card">
                <div class="error-card-header">
                    <i class="mdi mdi-alert-circle-outline"></i>
                    Error Message
                </div>
                <div class="error-card-body">
                    <div class="error-message">
                        <?= nl2br(Html::encode($model->error_message)) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if ($model->old_value || $model->new_value): ?>
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="section-title">
                    <i class="mdi mdi-compare"></i> Change Details
                </div>
                
                <div class="row">
                    <?php if ($model->old_value): ?>
                    <div class="col-md-6 mb-3">
                        <div class="change-card">
                            <div class="change-card-header-old">
                                <i class="mdi mdi-minus-circle"></i> Old Value
                            </div>
                            <div class="change-card-body">
                                <?php
                                $oldValue = $model->old_value;
                                $decoded = json_decode($oldValue, true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                    echo '<pre>' . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';
                                } else {
                                    echo '<pre>' . Html::encode($oldValue) . '</pre>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($model->new_value): ?>
                    <div class="col-md-6 mb-3">
                        <div class="change-card">
                            <div class="change-card-header-new">
                                <i class="mdi mdi-plus-circle"></i> New Value
                            </div>
                            <div class="change-card-body">
                                <?php
                                $newValue = $model->new_value;
                                $decoded = json_decode($newValue, true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                    echo '<pre>' . json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';
                                } else {
                                    echo '<pre>' . Html::encode($newValue) . '</pre>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($model->changes): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="mdi mdi-format-list-checks"></i> Field Changes
                            </div>
                            <div class="info-card-body">
                                <?php
                                $changes = json_decode($model->changes, true);
                                if (is_array($changes) && !empty($changes)) {
                                    echo '<table class="changes-table">';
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
                                        echo '<td class="value-old">' . Html::encode($change['old'] ?? '') . '</td>';
                                        echo '<td class="value-new">' . Html::encode($change['new'] ?? '') . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                } else {
                                    echo '<div class="change-card-body">';
                                    echo '<pre>' . Html::encode($model->changes) . '</pre>';
                                    echo '</div>';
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
    <?php endif; ?>
    
    <div class="row">
        <div class="col-12">
            <div class="text-center">
                <?= Html::a('<i class="mdi mdi-arrow-left"></i> Back to Audit Logs', 
                    ['index', 'company_id' => $model->company_id], 
                    ['class' => 'btn btn-modern btn-secondary-modern']) ?>
                    
               <?php
/** @var \app\models\Users|\app\models\User|null $user */
$user = Yii::$app->user->identity;
$isSuperAdmin = $user ? $user->isSuperAdmin() : false;
?>

<?php if ($isSuperAdmin): ?>
    <?= Html::a('<i class="mdi mdi-delete"></i> Delete', 
        ['delete', 'id' => $model->id], 
        [
            'class' => 'btn btn-modern btn-danger-modern ms-2',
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