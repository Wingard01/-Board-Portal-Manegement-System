<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\StringHelper;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Planning Tools';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.planning-tools-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14); /* Dark text, not blue */
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.planning-tools-index .mdi-tools {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.planning-tools-index .float-right .btn {
    margin-top: -2px;
}

/* Add Tool button styling */
.planning-tools-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.planning-tools-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.planning-tools-index .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.planning-tools-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Align header icons properly */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

/* Table text color */
td {
    padding-left: 1.35rem !important;
    color: rgb(33, 37, 41);
}
CSS;

$this->registerCss($css);
?>

<div class="planning-tools-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="mdi mdi-tools"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
            <!-- <p class="text-muted small mb-0">Manage planning tools across all companies</p> -->
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="mdi mdi-plus"></i>&nbsp;&nbsp;Add Planning Tool', ['add-tool'], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped align-middle'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'title',
                    'header' => '<div class="th-flex"><i class="mdi mdi-file-document-outline"></i> Title</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'contentOptions' => ['class' => 'fw-semibold'],
                ],
                [
                    'attribute' => 'description',
                    'header' => '<div class="th-flex"><i class="mdi mdi-text-box-outline"></i> Description</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($model) => $model->description ? StringHelper::truncateWords($model->description, 8) : '-',
                ],
                [
                    'attribute' => 'company_id',
                    'header' => '<div class="th-flex"><i class="mdi mdi-domain"></i> Company</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($model) => $model->company ? Html::encode($model->company->name) : '-',
                ],
                [
                    'attribute' => 'board_member_id',
                    'header' => '<div class="th-flex"><i class="mdi mdi-account-group-outline"></i> Board Member</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function($model) {
                        if ($model->boardMember && $model->boardMember->user) {
                            return Html::encode($model->boardMember->user->username);
                        }
                        return '-';
                    },
                ],
                [
                    'attribute' => 'start_date',
                    'header' => '<div class="th-flex"><i class="mdi mdi-calendar-start"></i> Start Date</div>',
                    'format' => ['date', 'php:M j, Y'],
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'contentOptions' => ['class' => 'text-nowrap'],
                ],
                [
                    'attribute' => 'end_date',
                    'header' => '<div class="th-flex"><i class="mdi mdi-calendar-end"></i> End Date</div>',
                    'format' => ['date', 'php:M j, Y'],
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'contentOptions' => ['class' => 'text-nowrap'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'header' => '<div class="th-flex"><i class="mdi mdi-cog-outline"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;width:130px;'],
                    'contentOptions' => ['class' => 'text-center'],
                    'buttons' => [
                        'view' => fn($url,$model) => Html::a('<i class="mdi mdi-eye"></i>', $url, [
                            'class'=>'action-icon','title'=>'View Details'
                        ]),
                        'update' => fn($url,$model) => Html::a('<i class="mdi mdi-pencil"></i>', $url, [
                            'class'=>'action-icon','title'=>'Edit'
                        ]),
                        'delete' => fn($url,$model) => Html::a('<i class="mdi mdi-delete"></i>', $url, [
                            'class'=>'action-icon','title'=>'Delete',
                            'data'=>['confirm'=>'Are you sure you want to delete this planning tool?','method'=>'post']
                        ]),
                    ],
                ],
            ],
        ]); ?>
    </div>

</div>
