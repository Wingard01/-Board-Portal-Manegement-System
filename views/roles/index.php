<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $currentUser app\models\Users */

$this->title = 'Roles';

/* Custom CSS to match board/user style */
$css = <<<CSS
.roles-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.roles-index .fa-shield-alt {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.roles-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.roles-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.roles-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 4px !important;
    padding: 0 !important;
    transition: color 0.2s ease;
}
.roles-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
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

<div class="roles-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-shield-alt"></i> <?= Html::encode($this->title) ?></h4>
        </div>

        <div class="col">
            <div class="float-right">
                <?php if (Yii::$app->user->can('role.create')): ?>
                    <?= Html::a('<i class="fa fa-plus"></i> Create Role', ['create'], ['class' => 'btn btn-primary']) ?>
                <?php endif; ?>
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
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fa fa-shield-alt"></i> Role Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'description',
                    'format' => 'ntext',
                    'header' => '<div class="th-flex"><i class="fa fa-align-left"></i> Description</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($m) => $m->description ?: '-',
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{permissions} {update} {delete}',
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'buttons' => [
                        'permissions' => fn($url, $model) => Yii::$app->user->can('permission.manage')
                            ? Html::a(
                                '<i class="fas fa-key action-icon"></i>',
                                ['rbac-web/assign-permissions', 'role' => $model->name], 
                                ['title' => 'Assign Permissions']
                            )
                            : '',

                        'update' => fn($url, $model) => Yii::$app->user->can('role.update')
                            ? Html::a('<i class="fas fa-edit action-icon"></i>', ['update', 'id' => $model->name], ['title' => 'Edit Role'])
                            : '',
                        'delete' => fn($url, $model) => Yii::$app->user->can('role.delete')
                            ? Html::a('<i class="fas fa-trash action-icon"></i>', ['delete', 'id' => $model->name], [
                                'title' => 'Delete Role',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this role?',
                                    'method' => 'post',
                                ],
                            ])
                            : '',
                    ],
                ],
            ],
        ]); ?>
    </div>
</div>