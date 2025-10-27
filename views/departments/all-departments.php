<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Departments';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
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
.department-index .fa-building,
.department-index .fa-briefcase,
.department-index .fa-user-tie {
    color: rgb(10, 12, 14A);
    font-size: 0.8rem;
}
.department-index .float-right .btn {
    margin-top: -2px;
}
.department-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.department-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.action-icon:hover {
    color: #155ab6 !important;
}
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}
CSS;
$this->registerCss($css);
?>

<div class="department-index">

    <div class="row mb-3">
        <div class="col">
            <h4><i class="fa fa-building"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fas fa-plus-circle"></i>&nbsp;&nbsp;Add Department', ['add-department'], ['class' => 'btn btn-primary aclink']) ?>
                <?= Html::a('<i class="fas fa-user-plus"></i>&nbsp;&nbsp;Add Department Member', ['department-members/add-member'], ['class' => 'btn btn-success aclink']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'name',
                    'header' => '<i class="fas fa-briefcase"></i> Department Name',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'company_id',
                    'header' => '<i class="fas fa-building"></i> Company',
                    'value' => function($model) { return $model->company ? $model->company->name : 'N/A'; },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'head_id',
                    'header' => '<i class="fas fa-user-tie"></i> Department Head',
                    'value' => function($model) { return $model->departmentHead ? $model->departmentHead->username : 'N/A'; },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete} {add-member}',
                    'buttons' => [
                        'update' => function($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['update-department', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Update Department',
                            ]);
                        },
                        'delete' => function($url, $model) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', ['delete-department', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Delete Department',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this department?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                        'add-member' => function($url, $model) {
                            return Html::a('<i class="fas fa-user-plus"></i>', ['department-members/add-member', 'department_id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Add Member',
                            ]);
                        },
                    ],
                    'header' => '<i class="fas fa-cog"></i> Actions',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>
</div>
