<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\AuditLogSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $actions array */
/* @var $entityTypes array */
/* @var $users array */

$this->title = 'Audit Logs';
$this->params['breadcrumbs'][] = $this->title;

// Get company name
$companyName = Yii::$app->session->get('company_name') ?? Yii::$app->user->identity->company->name ?? 'Company';
?>
<div class="audit-log-index">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <?= Html::a('<i class="mdi mdi-file-export"></i> Export CSV', 
                        ['export', 'company_id' => $companyId], 
                        ['class' => 'btn btn-primary', 'target' => '_blank']) ?>
                </div>
                <h4 class="page-title"><?= Html::encode($this->title) ?></h4>
                <p class="text-muted">Audit logs for <?= Html::encode($companyName) ?></p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    
                    <?php $form = ActiveForm::begin([
                        'action' => ['index'],
                        'method' => 'get',
                        'options' => [
                            'class' => 'form-inline mb-3',
                            'data-pjax' => 1
                        ]
                    ]); ?>
                    
                    <div class="row g-2">
                        <div class="col-md-2">
                            <?= $form->field($searchModel, 'date_from', [
                                'template' => '{input}',
                                'options' => ['class' => 'form-group']
                            ])->textInput([
                                'type' => 'date',
                                'class' => 'form-control',
                                'placeholder' => 'From Date'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-2">
                            <?= $form->field($searchModel, 'date_to', [
                                'template' => '{input}',
                                'options' => ['class' => 'form-group']
                            ])->textInput([
                                'type' => 'date',
                                'class' => 'form-control',
                                'placeholder' => 'To Date'
                            ]) ?>
                        </div>
                        
                        <div class="col-md-2">
                            <?= $form->field($searchModel, 'action', [
                                'template' => '{input}',
                                'options' => ['class' => 'form-group']
                            ])->dropDownList(
                                ['' => 'All Actions'] + $actions,
                                ['class' => 'form-control', 'prompt' => 'All Actions']
                            ) ?>
                        </div>
                        
                        <div class="col-md-2">
                            <?= $form->field($searchModel, 'entity_type', [
                                'template' => '{input}',
                                'options' => ['class' => 'form-group']
                            ])->dropDownList(
                                ['' => 'All Entities'] + $entityTypes,
                                ['class' => 'form-control', 'prompt' => 'All Entities']
                            ) ?>
                        </div>
                        
                        <div class="col-md-2">
                            <?= $form->field($searchModel, 'user_name', [
                                'template' => '{input}',
                                'options' => ['class' => 'form-group']
                            ])->dropDownList(
                                ['' => 'All Users'] + $users,
                                ['class' => 'form-control', 'prompt' => 'All Users']
                            ) ?>
                        </div>
                        
                        <div class="col-md-2">
                            <?= $form->field($searchModel, 'status', [
                                'template' => '{input}',
                                'options' => ['class' => 'form-group']
                            ])->dropDownList(
                                ['' => 'All Status', 'success' => 'Success', 'failed' => 'Failed'],
                                ['class' => 'form-control', 'prompt' => 'All Status']
                            ) ?>
                        </div>
                    </div>
                    
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <?= Html::submitButton('<i class="mdi mdi-filter"></i> Filter', ['class' => 'btn btn-primary']) ?>
                            <?= Html::a('<i class="mdi mdi-refresh"></i> Reset', ['index', 'company_id' => $companyId], ['class' => 'btn btn-secondary']) ?>
                        </div>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                    
                    <hr>
                    
                    <?php Pjax::begin(['id' => 'audit-logs-pjax', 'timeout' => 5000]); ?>
                    
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'tableOptions' => ['class' => 'table table-hover table-centered dt-responsive nowrap w-100'],
                        'columns' => [
                            [
                                'attribute' => 'created_at',
                                'format' => 'datetime',
                                'headerOptions' => ['style' => 'width: 180px;'],
                                'contentOptions' => ['style' => 'white-space: nowrap;'],
                            ],
                            [
                                'attribute' => 'user_name',
                                'headerOptions' => ['style' => 'width: 150px;'],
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
                                'filter' => $actions,
                                'headerOptions' => ['style' => 'width: 100px;'],
                            ],
                            [
                                'attribute' => 'entity_type',
                                'value' => function($model) use ($entityTypes) {
                                    return $entityTypes[$model->entity_type] ?? $model->entity_type;
                                },
                                'filter' => $entityTypes,
                                'headerOptions' => ['style' => 'width: 120px;'],
                            ],
                            [
                                'attribute' => 'entity_name',
                                'format' => 'html',
                                'value' => function($model) {
                                    if (!$model->entity_name) {
                                        return 'N/A';
                                    }
                                    
                                    $name = Html::encode($model->entity_name);
                                    if ($model->entity_id) {
                                        return Html::a($name, '#', [
                                            'class' => 'text-primary',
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
                                'contentOptions' => ['class' => 'text-monospace'],
                            ],
                            [
                                'attribute' => 'status',
                                'format' => 'html',
                                'value' => function($model) {
                                    if ($model->status === 'success') {
                                        return '<span class="badge badge-success">Success</span>';
                                    } else {
                                        return '<span class="badge badge-danger">Failed</span>';
                                    }
                                },
                                'filter' => [
                                    'success' => 'Success',
                                    'failed' => 'Failed'
                                ],
                                'headerOptions' => ['style' => 'width: 100px;'],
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
                                                'class' => 'btn btn-sm btn-info',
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
                            'options' => ['class' => 'pagination pagination-rounded'],
                            'linkOptions' => ['class' => 'page-link'],
                            'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                        ],
                    ]); ?>
                    
                    <?php Pjax::end(); ?>
                </div>
            </div>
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