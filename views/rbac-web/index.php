<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $permissions yii\rbac\Permission[] */

$this->title = 'Permissions';

/* Same custom CSS as roles */
$css = <<<CSS
.permissions-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.permissions-index .fa-key {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons (match roles style) */
.permissions-index .btn.btn-primary,
.permissions-index .btn.btn-success {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.permissions-index .btn.btn-primary:hover,
.permissions-index .btn.btn-success:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.permissions-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 4px !important;
    padding: 0 !important;
    transition: color 0.2s ease;
}
.permissions-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Card wrapper (same as roles) */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
CSS;

$this->registerCss($css);
?>

<div class="permissions-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-key"></i> <?= Html::encode($this->title) ?></h4>
        </div>

        <div class="col">
            <div class="float-right">
                <?php if (Yii::$app->user->can('permission.manage')): ?>
                    <?= Html::a('<i class="fa fa-plus"></i> Add Permission', ['create-permission'], [
                        'class' => 'btn btn-primary',
                        'encode' => false
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">
        <?= GridView::widget([
            'dataProvider' => new \yii\data\ArrayDataProvider([
                'allModels' => $permissions,
                'pagination' => ['pageSize' => 20],
            ]),
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],

            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fa fa-key"></i> Permission</div>',
                    'format' => 'text',
                ],

                [
                    'attribute' => 'description',
                    'format' => 'ntext',
                    'header' => '<div class="th-flex"><i class="fa fa-align-left"></i> Description</div>',
                    'value' => fn($m) => $m->description ?: '-',
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'buttons' => [
                        'update' => fn($url, $model) => Yii::$app->user->can('permission.manage')
                            ? Html::a(
                                '<i class="fas fa-edit action-icon"></i>',
                                ['update-permission', 'name' => $model->name],
                                ['title' => 'Edit Permission', 'encode' => false]
                            )
                            : '',

                        'delete' => fn($url, $model) => Yii::$app->user->can('permission.manage')
                            ? Html::a(
                                '<i class="fas fa-trash action-icon"></i>',
                                ['delete-permission', 'name' => $model->name],
                                [
                                    'title' => 'Delete Permission',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this permission?',
                                        'method' => 'post',
                                    ],
                                    'encode' => false
                                ]
                            )
                            : '',
                    ],
                ],
            ],
        ]); ?>
    </div>
</div>
