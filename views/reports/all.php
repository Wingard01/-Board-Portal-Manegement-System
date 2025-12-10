<?php
use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel app\models\CompanyReportSearch */

$this->title = 'All Company Reports';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .reports-index .form-header {
        font-size: 0.95rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .reports-index .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
    }

    .reports-index .icon-circle i {
        color: #000;
        font-size: 12px;
    }

    .reports-index .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }
    .reports-index .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    .reports-index .card-modern {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        overflow-x: auto; /* allow horizontal scrolling on small screens */
    }

    .reports-index .btn-sm {
        height: 28px;
        padding: 2px 8px;
        font-size: 0.8rem;
    }

    /* Table responsiveness */
    .reports-index table {
        width: 100%;
        min-width: 700px; /* optional: forces horizontal scroll on very small screens */
    }

    /* Empty message styling */
    .reports-index .empty-message {
        text-align: center;
        color: #6c757d;
        padding: 1rem;
        font-size: 0.9rem;
    }
</style>

<div class="reports-index card-modern">

    <!-- Header -->
    <h4 class="form-header">
        <span class="icon-circle"><i class="fa fa-file-alt"></i></span>
        <?= Html::encode($this->title) ?>
    </h4>
    <hr class="double-line">

    <!-- Responsive table wrapper -->
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel'  => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-bordered'],
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'companyName',
                    'label' => 'Company',
                    'value' => 'company.name',
                ],
                'title',
                [
                    'attribute' => 'report_type',
                    'filter' => \app\models\CompanyReport::getReportTypeOptions(),
                    'value' => function($model){
                        return \app\models\CompanyReport::getReportTypeOptions()[$model->report_type];
                    }
                ],
                [
                    'attribute' => 'uploader.username',
                    'label' => 'Submitted By'
                ],
                [
                    'attribute' => 'upload_date',
                    'format' => ['datetime', 'php:d M Y H:i']
                ],
                [
                    'attribute' => 'status',
                    'filter' => \app\models\CompanyReport::getStatusOptions(),
                    'format' => 'raw',
                    'value' => function($model){
                        $colors = [
                            'pending' => 'warning',
                            'reviewed' => 'info',
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        $color = $colors[$model->status] ?? 'secondary';
                        return '<span class="badge badge-' . $color . '">' . $model->status . '</span>';
                    }
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view}',
                    'buttons' => [
                        'view' => function($url, $model){
                            return Html::a(
                                '<i class="fa fa-eye"></i>',
                                ['/reports/viewall-reports', 'id' => $model->id],
                                ['class' => 'btn btn-sm btn-primary', 'title' => 'View Report']
                            );
                        }
                    ]
                ]
            ],
            'emptyText' => '<div class="empty-message">No reports found.</div>',
        ]); ?>
    </div>
</div>
