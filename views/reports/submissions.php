<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\CompanyReport;

$this->title = 'Report Submissions';
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $companyId]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="company-report-submissions">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title"><?= $this->title ?></h3>
                <?= Html::a('<i class="fa fa-plus"></i> Submit New Report', 
                    ['submit', 'company_id' => $companyId], 
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>
        </div>
        <div class="card-body">
            <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Filter Reports</h5>
                </div>
                <div class="card-body">
                    <?php $form = \yii\widgets\ActiveForm::begin([
                        'action' => ['submissions'],
                        'method' => 'get',
                        'options' => ['class' => 'form-inline']
                    ]) ?>
                    
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <?= $form->field($searchModel, 'title')->textInput([
                                'placeholder' => 'Search by title...'
                            ])->label(false) ?>
                        </div>
                        
                        <div class="col-md-2 mb-2">
                            <?= $form->field($searchModel, 'report_type')->dropDownList(
                                ['' => 'All Types'] + CompanyReport::getReportTypeOptions()
                            )->label(false) ?>
                        </div>
                        
                        <div class="col-md-2 mb-2">
                            <?= $form->field($searchModel, 'source_type')->dropDownList(
                                ['' => 'All Sources'] + CompanyReport::getSourceTypeOptions()
                            )->label(false) ?>
                        </div>
                        
                        <div class="col-md-2 mb-2">
                            <?= $form->field($searchModel, 'status')->dropDownList(
                                ['' => 'All Status'] + CompanyReport::getStatusOptions()
                            )->label(false) ?>
                        </div>
                        
                        <div class="col-md-3 mb-2">
                            <div class="form-group">
                                <?= Html::submitButton('<i class="fa fa-search"></i> Search', 
                                    ['class' => 'btn btn-primary']
                                ) ?>
                                <?= Html::a('<i class="fa fa-refresh"></i> Reset', 
                                    ['submissions', 'company_id' => $companyId], 
                                    ['class' => 'btn btn-default']
                                ) ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php \yii\widgets\ActiveForm::end() ?>
                </div>
            </div>

            <?php Pjax::begin(['timeout' => 10000, 'clientOptions' => ['container' => 'pjax-container']]) ?>
            
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-bordered table-hover'],
                'layout' => "{summary}\n{items}\n<div class=\"d-flex justify-content-between\">{pager}\n<div class=\"pull-right\">{summary}</div></div>",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::a(Html::encode($model->title), 
                                ['view', 'id' => $model->id], 
                                ['data-pjax' => '0']
                            );
                        }
                    ],
                    
                    [
                        'attribute' => 'report_type',
                        'value' => function($model) {
                            return CompanyReport::getReportTypeOptions()[$model->report_type] ?? $model->report_type;
                        },
                        'filter' => CompanyReport::getReportTypeOptions(),
                        'contentOptions' => ['style' => 'width: 150px;']
                    ],
                    
                    [
                        'attribute' => 'source_type',
                        'value' => function($model) {
                            return $model->getSourceName();
                        },
                        'contentOptions' => ['style' => 'width: 150px;']
                    ],
                    
                    [
                        'attribute' => 'upload_date',
                        'format' => ['date', 'php:d M Y'],
                        'contentOptions' => ['style' => 'width: 120px;']
                    ],
                    
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function($model) {
                            $statusColors = [
                                'pending' => 'warning',
                                'reviewed' => 'info',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'archived' => 'secondary'
                            ];
                            $color = $statusColors[$model->status] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . 
                                   (CompanyReport::getStatusOptions()[$model->status] ?? $model->status) . 
                                   '</span>';
                        },
                        'filter' => CompanyReport::getStatusOptions(),
                        'contentOptions' => ['style' => 'width: 130px;']
                    ],
                    
                    [
                        'attribute' => 'file_name',
                        'format' => 'raw',
                        'value' => function($model) {
                            if ($model->file_path) {
                                $ext = pathinfo($model->original_filename, PATHINFO_EXTENSION);
                                $icon = 'fa-file';
                                
                                if (in_array($ext, ['pdf'])) $icon = 'fa-file-pdf';
                                elseif (in_array($ext, ['doc', 'docx'])) $icon = 'fa-file-word';
                                elseif (in_array($ext, ['xls', 'xlsx'])) $icon = 'fa-file-excel';
                                elseif (in_array($ext, ['ppt', 'pptx'])) $icon = 'fa-file-powerpoint';
                                
                                return '<i class="fa ' . $icon . ' text-primary"></i> ' . 
                                       Html::encode($model->original_filename);
                            }
                            return '<span class="text-muted">No file</span>';
                        }
                    ],
                    
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {download} {update-status}',
                        'buttons' => [
                            'view' => function($url, $model, $key) {
                                return Html::a('<i class="fa fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-primary',
                                    'title' => 'View Details',
                                    'data-pjax' => '0'
                                ]);
                            },
                            'download' => function($url, $model, $key) {
                                if ($model->file_path) {
                                    return Html::a('<i class="fa fa-download"></i>', 
                                        ['download', 'id' => $model->id], 
                                        [
                                            'class' => 'btn btn-sm btn-primary',
                                            'title' => 'Download File',
                                            'data-pjax' => '0'
                                        ]
                                    );
                                }
                                return '';
                            },
                            'update-status' => function($url, $model, $key) {
                                if (Yii::$app->user->can('reviewReports')) {
                                    return Html::a('<i class="fa fa-edit"></i>', 
                                        ['update-status', 'id' => $model->id], 
                                        [
                                            'class' => 'btn btn-sm btn-primary',
                                            'title' => 'Update Status',
                                            'data-pjax' => '0'
                                        ]
                                    );
                                }
                                return '';
                            }
                        ],
                        'contentOptions' => ['style' => 'width: 120px; text-align: center;']
                    ],
                ],
            ]) ?>
            
            <?php Pjax::end() ?>
        </div>
    </div>
</div>