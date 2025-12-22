<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\widgets\ActiveForm;
use app\models\CompanyReport;

$this->title = 'Report Submissions';
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $companyId]];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Reused Styling from Submit/Add Company Pages -->
<style>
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
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i {
        color: rgb(10, 12, 14);
        font-size: 1.1rem;
    }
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
    .icon-circle i {
        color: #000;
        font-size: 10px;
    }
    .form-control:not(textarea), .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }
    textarea.form-control {
        min-height: 100px;
    }
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    ::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }
</style>

<div class="company-report-submissions">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-file-text-o"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <!-- New Report Button -->
            <div class="mb-3">
                <?= Html::a('<i class="fa fa-plus"></i> Submit New Report',
                    ['submit', 'company_id' => $companyId],
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>

            <!-- Filter Card -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="form-header">
                        <span class="icon-circle"><i class="fa fa-search"></i></span>
                        Filter Reports
                    </h5>
                </div>

                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['submissions', 'company_id' => $companyId],
                    ]); ?>

                    <div class="row">

                        <div class="col-md-3 mb-2">
                            <?= $form->field($searchModel, 'title')->textInput([
                                'placeholder' => 'Search title...',
                                'class' => 'form-control'
                            ])->label('') ?>
                        </div>

                        <div class="col-md-2 mb-2">
                            <?= $form->field($searchModel, 'report_type')->dropDownList(
                                ['' => 'All Types'] + CompanyReport::getReportTypeOptions(),
                                ['class' => 'form-select']
                            )->label('') ?>
                        </div>

                        <div class="col-md-2 mb-2">
                            <?= $form->field($searchModel, 'source_type')->dropDownList(
                                ['' => 'All Sources'] + CompanyReport::getSourceTypeOptions(),
                                ['class' => 'form-select']
                            )->label('') ?>
                        </div>

                        <div class="col-md-2 mb-2">
                            <?= $form->field($searchModel, 'status')->dropDownList(
                                ['' => 'All Status'] + CompanyReport::getStatusOptions(),
                                ['class' => 'form-select']
                            )->label('') ?>
                        </div>

                        <div class="col-md-3 mb-2 d-flex align-items-center gap-2">
                            <?= Html::submitButton('<i class="fa fa-search"></i> Search', ['class' => 'btn btn-primary']) ?>
                            <?= Html::a('<i class="fa fa-refresh"></i> Reset',
                                ['submissions', 'company_id' => $companyId],
                                ['class' => 'btn btn-secondary']
                            ) ?>
                        </div>

                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

            <!-- GridView List -->
            <?php Pjax::begin(['timeout' => 8000]) ?>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-bordered table-hover'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => fn($model) =>
                            Html::a(Html::encode($model->title),
                                ['view', 'id' => $model->id],
                                ['data-pjax' => 0]
                            )
                    ],

                    [
                        'attribute' => 'report_type',
                        'value' => fn($model) =>
                            CompanyReport::getReportTypeOptions()[$model->report_type] ?? $model->report_type,
                        'contentOptions' => ['style' => 'width:150px;']
                    ],

                    [
                        'attribute' => 'source_type',
                        'value' => fn($model) => $model->getSourceName(),
                        'contentOptions' => ['style' => 'width:150px;']
                    ],

                    [
                        'attribute' => 'upload_date',
                        'format' => ['date', 'php:d M Y'],
                        'contentOptions' => ['style' => 'width:120px;']
                    ],

                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $colors = [
                                'pending' => 'warning',
                                'reviewed' => 'info',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'archived' => 'secondary'
                            ];
                            $badge = $colors[$model->status] ?? 'secondary';
                            return "<span class='badge badge-$badge'>" .
                                (CompanyReport::getStatusOptions()[$model->status] ?? $model->status)
                                . "</span>";
                        },
                        'contentOptions' => ['style' => 'width:120px;']
                    ],

                    [
                        'attribute' => 'file_name',
                        'format' => 'raw',
                        'value' => fn($model) =>
                            $model->file_path
                                ? "<i class='fa fa-file text-primary'></i> " . Html::encode($model->original_filename)
                                : '<span class="text-muted">No file</span>'
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {download} {update-status}',
                        'buttons' => [
                            'view' => fn($url, $model) =>
                                Html::a('<i class="fa fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-primary',
                                    'title' => 'View',
                                    'data-pjax' => 0
                                ]),
                            'download' => fn($url, $model) =>
                                $model->file_path
                                    ? Html::a('<i class="fa fa-download"></i>',
                                        ['download', 'id' => $model->id],
                                        [
                                            'class' => 'btn btn-sm btn-primary',
                                            'title' => 'Download',
                                            'data-pjax' => 0
                                        ])
                                    : '',
                            'update-status' => fn($url, $model) =>
                                Yii::$app->user->can('reviewReports')
                                    ? Html::a('<i class="fa fa-edit"></i>',
                                        ['update-status', 'id' => $model->id],
                                        [
                                            'class' => 'btn btn-sm btn-primary',
                                            'title' => 'Update Status',
                                            'data-pjax' => 0
                                        ])
                                    : ''
                        ],
                        'contentOptions' => ['style' => 'width:140px;text-align:center;']
                    ],
                ],
            ]) ?>

            <?php Pjax::end() ?>

        </div>
    </div>
</div>

