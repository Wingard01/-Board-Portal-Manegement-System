<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\CompanyReport;

$this->title = 'Resolutions Reports';
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $companyId]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="resolutions-report">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title"><?= $this->title ?></h3>
                        <?= Html::a('<i class="fa fa-upload"></i> Submit Resolutions Report', 
                            ['submit', 'company_id' => $companyId, 'report_type' => 'resolutions'], 
                            ['class' => 'btn btn-success btn-sm']
                        ) ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title">Filter Resolutions</h5>
                        </div>
                        <div class="card-body">
                            <?php $form = ActiveForm::begin([
                                'method' => 'get',
                                'action' => ['resolutions', 'company_id' => $companyId],
                            ]) ?>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <?= $form->field($model, 'start_date')->input('date') ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'end_date')->input('date') ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'meeting_type')->dropDownList([
                                        '' => 'All Meetings',
                                        'board' => 'Board Meetings',
                                        'committee' => 'Committee Meetings',
                                        'agm' => 'AGM',
                                        'egm' => 'EGM',
                                        'other' => 'Other Meetings'
                                    ]) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'status')->dropDownList([
                                        '' => 'All Status',
                                        'pending' => 'Pending',
                                        'approved' => 'Approved',
                                        'implemented' => 'Implemented',
                                        'rejected' => 'Rejected'
                                    ]) ?>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'resolution_number')->textInput(['placeholder' => 'Resolution Number']) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'keyword')->textInput(['placeholder' => 'Search in title/description']) ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <?= Html::submitButton('<i class="fa fa-search"></i> Generate Report', 
                                    ['class' => 'btn btn-primary']
                                ) ?>
                                <?= Html::a('<i class="fa fa-refresh"></i> Reset', 
                                    ['resolutions', 'company_id' => $companyId], 
                                    ['class' => 'btn btn-default']
                                ) ?>
                            </div>
                            
                            <?php ActiveForm::end() ?>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
                    <?php if ($summary): ?>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-primary">
                                        <i class="fa fa-gavel"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Resolutions</span>
                                        <span class="info-box-number"><?= $summary['total_resolutions'] ?? 0 ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-success">
                                        <i class="fa fa-check-circle"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Approved</span>
                                        <span class="info-box-number"><?= $summary['approved'] ?? 0 ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning">
                                        <i class="fa fa-clock"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Pending</span>
                                        <span class="info-box-number"><?= $summary['pending'] ?? 0 ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info">
                                        <i class="fa fa-cogs"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Implemented</span>
                                        <span class="info-box-number"><?= $summary['implemented'] ?? 0 ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Report Table -->
                    <?php if ($dataProvider): ?>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Resolutions Report</h5>
                            </div>
                            <div class="card-body">
                                <?php Pjax::begin(['id' => 'resolutions-report-pjax']) ?>
                                
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'tableOptions' => ['class' => 'table table-bordered table-hover'],
                                    'layout' => "{summary}\n{items}\n{pager}",
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        
                                        [
                                            'attribute' => 'resolution_number',
                                            'header' => 'Resolution #',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                return '<strong>' . Html::encode($data['resolution_number'] ?? 'N/A') . '</strong>';
                                            }
                                        ],
                                        
                                        [
                                            'attribute' => 'title',
                                            'header' => 'Title/Description',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $title = Html::encode($data['title'] ?? '');
                                                $desc = isset($data['description']) ? 
                                                    '<small class="text-muted d-block">' . 
                                                    substr(Html::encode($data['description']), 0, 100) . 
                                                    (strlen($data['description']) > 100 ? '...' : '') . 
                                                    '</small>' : '';
                                                return $title . $desc;
                                            }
                                        ],
                                        
                                        [
                                            'attribute' => 'meeting_type',
                                            'header' => 'Meeting Type',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $types = [
                                                    'board' => 'Board',
                                                    'committee' => 'Committee',
                                                    'agm' => 'AGM',
                                                    'egm' => 'EGM',
                                                    'other' => 'Other'
                                                ];
                                                $type = $data['meeting_type'] ?? 'other';
                                                $badgeColor = [
                                                    'board' => 'primary',
                                                    'committee' => 'info',
                                                    'agm' => 'success',
                                                    'egm' => 'warning',
                                                    'other' => 'secondary'
                                                ];
                                                return '<span class="badge badge-' . ($badgeColor[$type] ?? 'secondary') . '">' . 
                                                       ($types[$type] ?? ucfirst($type)) . '</span>';
                                            }
                                        ],
                                        
                                        [
                                            'attribute' => 'meeting_date',
                                            'header' => 'Meeting Date',
                                            'format' => ['date', 'php:d M Y'],
                                            'contentOptions' => ['style' => 'width: 120px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'status',
                                            'header' => 'Status',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'success',
                                                    'implemented' => 'info',
                                                    'rejected' => 'danger'
                                                ];
                                                $status = $data['status'] ?? 'pending';
                                                return '<span class="badge badge-' . ($statusColors[$status] ?? 'secondary') . '">' . 
                                                       ucfirst($status) . '</span>';
                                            },
                                            'contentOptions' => ['style' => 'width: 120px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'implementation_date',
                                            'header' => 'Impl. Date',
                                            'format' => ['date', 'php:d M Y'],
                                            'visible' => $model->status == 'implemented',
                                            'contentOptions' => ['style' => 'width: 120px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'proposed_by',
                                            'header' => 'Proposed By',
                                            'contentOptions' => ['style' => 'width: 150px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'votes_for',
                                            'header' => 'Votes For',
                                            'contentOptions' => ['style' => 'text-align: center; width: 100px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'votes_against',
                                            'header' => 'Votes Against',
                                            'contentOptions' => ['style' => 'text-align: center; width: 100px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'abstentions',
                                            'header' => 'Abstentions',
                                            'contentOptions' => ['style' => 'text-align: center; width: 100px;']
                                        ],
                                        
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'template' => '{view} {download}',
                                            'buttons' => [
                                                'view' => function($url, $data) use ($companyId) {
                                                    return Html::a('<i class="fa fa-eye"></i>', 
                                                        ['view-resolution', 'id' => $data['id'] ?? 0], 
                                                        ['class' => 'btn btn-xs btn-info', 'title' => 'View Details']
                                                    );
                                                },
                                                'download' => function($url, $data) use ($companyId) {
                                                    if (isset($data['attachment']) && $data['attachment']) {
                                                        return Html::a('<i class="fa fa-download"></i>', 
                                                            ['download-resolution', 'id' => $data['id'] ?? 0], 
                                                            ['class' => 'btn btn-xs btn-success', 'title' => 'Download Attachment']
                                                        );
                                                    }
                                                    return '';
                                                }
                                            ],
                                            'contentOptions' => ['style' => 'text-align: center; width: 100px;']
                                        ],
                                    ],
                                ]) ?>
                                
                                <?php Pjax::end() ?>
                                
                                <!-- Export Options -->
                                <div class="mt-4">
                                    <div class="btn-group">
                                        <?= Html::a('<i class="fa fa-file-pdf"></i> Export as PDF', 
                                            ['export-resolutions', 'company_id' => $companyId, 'format' => 'pdf'], 
                                            ['class' => 'btn btn-danger', 'target' => '_blank']
                                        ) ?>
                                        <?= Html::a('<i class="fa fa-file-word"></i> Export as Word', 
                                            ['export-resolutions', 'company_id' => $companyId, 'format' => 'word'], 
                                            ['class' => 'btn btn-primary']
                                        ) ?>
                                        <?= Html::a('<i class="fa fa-print"></i> Print Report', 
                                            'javascript:window.print()', 
                                            ['class' => 'btn btn-info']
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            Please select date range and filters to generate the resolutions report.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Initialize date pickers
    $('#resolutionsreport-start_date, #resolutionsreport-end_date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true
    });
JS);
?>