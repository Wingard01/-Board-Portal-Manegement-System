<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ExecutiveManagementSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Executive Management';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.executive-management-index {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    padding: 20px 25px;
    margin-top: 10px;
}

/* Title styling */
.executive-management-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.executive-management-index .fa-users {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.executive-management-index .float-right .btn {
    margin-top: -2px;
}

/* Unified button styles */
.executive-management-index .btn {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none !important;
    color: #fff !important;
}
.executive-management-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.executive-management-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.action-icon:hover {
    color: #155ab6 !important;
}

/* Header layout */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

/* Table cell spacing */
td {
    padding-left: 1.35rem !important;
}
CSS;
$this->registerCss($css);
?>

<div class="executive-management-index">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-users"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Executive', ['create'], ['class' => 'btn btn-primary aclink']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'user_id',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i><span>Executive</span></div>',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $name = $model->user->name ?? 'Unknown';
                        $email = $model->user->email ?? '';
                        return Html::encode($name) . '<br><small class="text-muted">' . Html::encode($email) . '</small>';
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'position',
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i><span>Position</span></div>',
                    'value' => function ($model) {
                        return Html::encode($model->getPositionLabel() ?? $model->position);
                    },
                    'filter' => Html::activeDropDownList(
                        $searchModel,
                        'position',
                        array_merge(['' => 'All Positions'], \app\models\ExecutiveManagement::getPositions()),
                        ['class' => 'form-control form-control-sm']
                    ),
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'reports_to_user_id',
                    'header' => '<div class="th-flex"><i class="fas fa-level-up-alt"></i><span>Reports To</span></div>',
                    'value' => function ($model) {
                        if ($model->reportsToUser) {
                            return Html::encode($model->reportsToUser->name ?? '');
                        }
                        return 'Board of Directors';
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'department_id',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i><span>Department</span></div>',
                    'value' => function ($model) {
                        return $model->departments? Html::encode($model->department->name) : '—';
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'appointment_date',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i><span>Appointment Date</span></div>',
                    'format' => ['date', 'php:Y-m-d'],
                    'filter' => Html::activeTextInput($searchModel, 'appointment_date', [
                        'class' => 'form-control form-control-sm',
                        'type' => 'date'
                    ]),
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'is_active',
                    'header' => '<div class="th-flex"><i class="fas fa-check-circle"></i><span>Status</span></div>',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->is_active 
                            ? '<span style="color: #28a745; font-size: 11px;">Active</span>' 
                            : '<span style="color: #dc3545; font-size: 11px;">Inactive</span>';
                    },
                    'filter' => Html::activeDropDownList(
                        $searchModel,
                        'is_active',
                        ['' => 'All', 1 => 'Active', 0 => 'Inactive'],
                        ['class' => 'form-control form-control-sm']
                    ),
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i>', $url, [
                                'class' => 'action-icon',
                                'title' => 'View',
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', $url, [
                                'class' => 'action-icon',
                                'title' => 'Update',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', $url, [
                                'class' => 'action-icon',
                                'title' => 'Delete',
                                'data' => [
                                    'confirm' => 'Are you sure you want to remove this executive?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i><span>Actions</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>
</div>