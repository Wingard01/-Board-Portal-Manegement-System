<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Departments';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.department-index {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    padding: 20px 25px;
    margin-top: 10px;
}

/* Title styling */
.department-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.department-index .fa-building {
    color: rgb(10, 12, 14A);
    font-size: 0.8rem;
}
.department-index .float-right .btn {
    margin-top: -2px;
}

/* Unified button styles (blue fill for both) */
.department-index .btn {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none !important;
    color: #fff !important;
}
.department-index .btn.btn-primary,
.department-index .btn.btn-success {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.department-index .btn.btn-primary:hover,
.department-index .btn.btn-success:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.department-index .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.department-index .action-icon:hover {
    color: #0c47a1;
}

/* Compact icons */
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

<div class="department-index">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-building"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Department', ['add-department'], ['class' => 'btn btn-primary aclink']) ?>
                <?= Html::a('<i class="fa fa-user-plus"></i>&nbsp;&nbsp;Add Department Member', ['department-members/add-member'], ['class' => 'btn btn-success aclink']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i><span>Department Name</span></div>',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'company_id',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i><span>Company</span></div>',
                    'value' => function ($model) {
                        return $model->company ? $model->company->name : '<span class="text-muted">N/A</span>';
                    },
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'head_id',
                    'header' => '<div class="th-flex"><i class="fas fa-user-tie"></i><span>Department Head</span></div>',
                    'value' => function ($model) {
                        return $model->departmentHead ? Html::encode($model->departmentHead->username) : '<span class="text-muted">N/A</span>';
                    },
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete} {add-member}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['update-department', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Update Department',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', ['delete-department', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Delete Department',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this department?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                        'add-member' => function ($url, $model) {
                            return Html::a('<i class="fas fa-user-plus"></i>', ['department-members/add-member', 'department_id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Add Member',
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
