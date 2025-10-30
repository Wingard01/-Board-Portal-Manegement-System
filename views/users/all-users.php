<?php
use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

$this->title = 'All Users';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.users-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.users-index .fa-user {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.users-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.users-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.users-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.users-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

td {
    padding-left: 1.35rem !important;
}

/* Card wrapper */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
CSS;

$this->registerCss($css);
?>

<div class="users-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-user"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add User', ['add-user'], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'username',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i> Username</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'email',
                    'header' => '<div class="th-flex"><i class="fas fa-envelope"></i> Email</div>',
                    'format' => 'raw',
                    'value' => fn($model) => $model->email ? Html::encode($model->email) : '<span class="text-muted">N/A</span>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'company_id',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i> Company</div>',
                    'value' => fn($model) => $model->company ? Html::encode($model->company->name) : '-',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'role_name',
                    'label' => '<div class="th-flex"><i class="fas fa-user-shield"></i> Role</div>',
                    'format' => 'raw',
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'created_at',
                    'label' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Created</div>',
                    'format' => ['datetime', 'php:Y-m-d H:i:s'],
                    'encodeLabel' => false,
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'contentOptions' => ['class' => 'text-center'],
                    'buttons' => [
                        'view' => fn($url, $model) => Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                            'title' => 'View',
                            'class' => 'action-icon',
                        ]),
                        'update' => fn($url, $model) => Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                            'title' => 'Edit',
                            'class' => 'action-icon',
                        ]),
                        'delete' => fn($url, $model) => Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                            'title' => 'Delete',
                            'class' => 'action-icon',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this user?',
                                'method' => 'post',
                            ],
                        ]),
                    ],
                ],
            ],
        ]); ?>
    </div>

</div>
