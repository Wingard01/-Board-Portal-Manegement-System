<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
$this->title = 'Audit Logs';

/* @var $this yii\web\View */
/* @var $searchModel app\models\AuditLogSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $actions array */
/* @var $entityTypes array */
/* @var $users array */


$this->params['breadcrumbs'][] = $this->title;

// Get company name
$companyName = Yii::$app->session->get('company_name') ?? Yii::$app->user->identity->company->name ?? 'Company';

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
    .stat-box {
        border-radius: 8px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 15px;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: #1a73e8;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stat-icon i {
        color: #fff;
        font-size: 20px;
    }
    .stat-content {
        flex: 1;
    }
    .stat-label {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 4px;
    }
    .stat-value {
        font-size: 1.25rem;
        font-weight: 600;
        color: #0a0c0e;
    }
    table.table-modern th {
        background: #f1f3f5;
        font-weight: 600;
        font-size: 0.875rem;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
    }
    table.table-modern td, table.table-modern th {
        padding: 10px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9;
    }
    table.table-modern tbody tr:hover {
        background-color: #f8fafc;
    }
    .btn-modern {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .btn-primary-modern {
        background: #1a73e8;
        border: none;
        color: #fff;
    }
    .btn-primary-modern:hover {
        background: #1557b0;
        color: #fff;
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
    .filter-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #475569;
        margin-bottom: 6px;
        display: block;
    }
    .form-control, .form-select {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.875rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }
    .badge-modern {
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: 500;
        font-size: 0.8rem;
    }
    .badge-success-modern {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-danger-modern {
        background: #fee2e2;
        color: #991b1b;
    }
    .text-monospace-modern {
        font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
        font-size: 0.8rem;
        color: #64748b;
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .entity-link {
        color: #1a73e8;
        text-decoration: none;
        font-weight: 500;
    }
    .entity-link:hover {
        color: #1557b0;
        text-decoration: underline;
    }
    .export-btn {
        background: #fff;
        border: 1px solid #e5e7eb;
        color: #475569;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .export-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #334155;
    }
    .company-subtitle {
        font-size: 0.875rem;
        color: #64748b;
        margin-top: 4px;
    }
    .pagination {
        margin: 15px 0;
        justify-content: center;
    }
    .page-link {
        color: #1a73e8;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        margin: 0 3px;
        padding: 6px 12px;
    }
    .page-link:hover {
        background: #1a73e8;
        color: #fff;
        border-color: #1a73e8;
    }
    .page-item.active .page-link {
        background: #1a73e8;
        border-color: #1a73e8;
    }
");
?>

<div class="audit-log-index">
    <div class="row mb-3 align-items-center">
        <div class="col-md-8">
            <div class="page-header">
                <span class="icon-circle">
                    <i class="mdi mdi-shield-check"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </div>
            <p class="company-subtitle">Complete activity tracking for <?= Html::encode($companyName) ?></p>
        </div>
        <div class="col-md-4 text-end">
            <?= Html::a('<i class="mdi mdi-download"></i> Export CSV', 
                ['export', 'company_id' => $companyId], 
                ['class' => 'export-btn', 'target' => '_blank']) ?>
        </div>
    </div>
    <hr class="double-line">

    <!-- Filters Card -->
    <div class="card-modern">
        <div class="page-header mb-3">
            <span class="icon-circle">
                <i class="mdi mdi-filter-variant"></i>
            </span>
            Filter Audit Logs
        </div>
        
        <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
            'options' => [
                'data-pjax' => 1
            ]
        ]); ?>
        
        <div class="row g-3">
            <div class="col-md-6 col-lg-2">
                <label class="filter-label">Date From</label>
                <?= $form->field($searchModel, 'date_from', [
                    'template' => '{input}',
                    'options' => ['class' => '']
                ])->textInput([
                    'type' => 'date',
                    'class' => 'form-control',
                    'placeholder' => 'Start Date'
                ]) ?>
            </div>
            
            <div class="col-md-6 col-lg-2">
                <label class="filter-label">Date To</label>
                <?= $form->field($searchModel, 'date_to', [
                    'template' => '{input}',
                    'options' => ['class' => '']
                ])->textInput([
                    'type' => 'date',
                    'class' => 'form-control',
                    'placeholder' => 'End Date'
                ]) ?>
            </div>
            
            <div class="col-md-6 col-lg-2">
                <label class="filter-label">Action</label>
                <?= $form->field($searchModel, 'action', [
                    'template' => '{input}',
                    'options' => ['class' => '']
                ])->dropDownList(
                    ['' => 'All Actions'] + $actions,
                    ['class' => 'form-select']
                ) ?>
            </div>
            
            <div class="col-md-6 col-lg-2">
                <label class="filter-label">Entity Type</label>
                <?= $form->field($searchModel, 'entity_type', [
                    'template' => '{input}',
                    'options' => ['class' => '']
                ])->dropDownList(
                    ['' => 'All Entities'] + $entityTypes,
                    ['class' => 'form-select']
                ) ?>
            </div>
            
            <div class="col-md-6 col-lg-2">
                <label class="filter-label">User</label>
                <?= $form->field($searchModel, 'user_name', [
                    'template' => '{input}',
                    'options' => ['class' => '']
                ])->dropDownList(
                    ['' => 'All Users'] + $users,
                    ['class' => 'form-select']
                ) ?>
            </div>
            
            <div class="col-md-6 col-lg-2">
                <label class="filter-label">Status</label>
                <?= $form->field($searchModel, 'status', [
                    'template' => '{input}',
                    'options' => ['class' => '']
                ])->dropDownList(
                    ['' => 'All Status', 'success' => 'Success', 'failed' => 'Failed'],
                    ['class' => 'form-select']
                ) ?>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-12">
                <?= Html::submitButton('<i class="mdi mdi-magnify"></i> Apply Filters', ['class' => 'btn btn-modern btn-primary-modern me-2']) ?>
                <?= Html::a('<i class="mdi mdi-refresh"></i> Clear Filters', ['index', 'company_id' => $companyId], ['class' => 'btn btn-modern btn-secondary-modern']) ?>
            </div>
        </div>
        
        <?php ActiveForm::end(); ?>
    </div>

    <!-- Data Card -->
    <div class="card-modern">
        <div class="page-header mb-3">
            <span class="icon-circle">
                <i class="mdi mdi-format-list-bulleted"></i>
            </span>
            Audit Log Entries
        </div>
        
        <div class="table-responsive">
            <?php Pjax::begin(['id' => 'audit-logs-pjax', 'timeout' => 5000]); ?>
            
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover table-modern'],
                'layout' => "{items}\n{pager}",
                'columns' => [
                    [
                        'attribute' => 'created_at',
                        'format' => 'datetime',
                        'headerOptions' => ['style' => 'width: 180px;'],
                        'contentOptions' => ['style' => 'white-space: nowrap; font-weight: 500;'],
                    ],
                    [
                        'attribute' => 'user_name',
                        'headerOptions' => ['style' => 'width: 150px;'],
                        'contentOptions' => ['style' => 'font-weight: 500;'],
                    ],
                    [
                        'attribute' => 'user_role',
                        'headerOptions' => ['style' => 'width: 120px;'],
                    ],
                    [
                        'attribute' => 'action',
                        'value' => function($model) use ($actions) {
                            return $actions[$model->action] ?? $model->action;
                        },
                        'headerOptions' => ['style' => 'width: 120px;'],
                    ],
                    [
                        'attribute' => 'entity_type',
                        'value' => function($model) use ($entityTypes) {
                            return $entityTypes[$model->entity_type] ?? $model->entity_type;
                        },
                        'headerOptions' => ['style' => 'width: 120px;'],
                    ],
                    [
                        'attribute' => 'entity_name',
                        'format' => 'html',
                        'value' => function($model) {
                            if (!$model->entity_name) {
                                return '<span class="text-muted">N/A</span>';
                            }
                            
                            $name = Html::encode($model->entity_name);
                            if ($model->entity_id) {
                                return Html::a($name, '#', [
                                    'class' => 'entity-link',
                                    'title' => 'View details',
                                    'data-toggle' => 'tooltip',
                                    'onclick' => 'return false;'
                                ]);
                            }
                            return $name;
                        },
                    ],
                    [
                        'attribute' => 'ip_address',
                        'headerOptions' => ['style' => 'width: 140px;'],
                        'format' => 'html',
                        'value' => function($model) {
                            return '<span class="text-monospace-modern">' . Html::encode($model->ip_address) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'html',
                        'value' => function($model) {
                            if ($model->status === 'success') {
                                return '<span class="badge badge-modern badge-success-modern"><i class="mdi mdi-check-circle"></i> Success</span>';
                            } else {
                                return '<span class="badge badge-modern badge-danger-modern"><i class="mdi mdi-alert-circle"></i> Failed</span>';
                            }
                        },
                        'headerOptions' => ['style' => 'width: 110px;'],
                        'contentOptions' => ['class' => 'text-center'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="mdi mdi-eye"></i>', 
                                    ['view', 'id' => $model->id], 
                                    [
                                        'class' => 'btn btn-sm btn-primary-modern btn-modern',
                                        'title' => 'View Details',
                                        'data-toggle' => 'tooltip',
                                        'data-pjax' => 0
                                    ]);
                            },
                        ],
                        'headerOptions' => ['style' => 'width: 80px;'],
                        'contentOptions' => ['class' => 'text-center'],
                    ],
                ],
                'pager' => [
                    'options' => ['class' => 'pagination'],
                    'linkOptions' => ['class' => 'page-link'],
                    'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                ],
            ]); ?>
            
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

<?php
$this->registerJs("
    // Initialize tooltips
    $('[data-toggle=\"tooltip\"]').tooltip();
    
    // Auto refresh every 30 seconds
    setInterval(function(){
        $.pjax.reload({container: '#audit-logs-pjax', timeout: 5000});
    }, 30000);
    
    // Submit form on Enter key in date fields
    $('input[type=\"date\"]').keypress(function(e) {
        if (e.which == 13) {
            $(this).closest('form').submit();
        }
    });
");
?>