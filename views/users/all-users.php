<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Users';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

            <div class="mb-3">
                <?= Html::a('<i class="bi bi-person-plus-fill me-2 text-secondary"></i> Add New User', ['add-user'], [
                    'class' => 'btn btn-primary',
                    'encode' => false
                ]) ?>
            </div>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-striped table-bordered align-middle'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'username',
                    'email',
                    
                    // Company Column for Super Admin
                    [
                        'attribute' => 'company_id',
                        'label' => 'Company',
                        'value' => function($model) {
                            return $model->company ? Html::encode($model->company->name) : '-';
                        },
                        'contentOptions' => ['class' => 'text-center'],
                    ],

                    // Role Column
                    [
                        'label' => 'Role',
                        'value' => function ($model) {
                            $roles = Yii::$app->authManager->getRolesByUser($model->id);
                            if (!empty($roles)) {
                                return implode(', ', array_keys($roles));
                            }
                            return 'Not assigned';
                        },
                        'contentOptions' => ['class' => 'text-center text-secondary fw-semibold'],
                    ],
                    
                    // Created At Column
                    [
                        'attribute' => 'created_at',
                        'label' => 'Created',
                        'format' => ['datetime', 'php:Y-m-d H:i:s'],
                        'contentOptions' => ['class' => 'text-center'],
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete} {assign-role}',
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'text-center', 'style' => 'width: 180px;'],
                        'contentOptions' => ['class' => 'text-center'],
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a(
                                    '<i class="mdi mdi-eye"></i>', 
                                    $url, 
                                    [
                                        'class' => 'btn btn-sm btn-info',
                                        'title' => 'View Details',
                                        'data-toggle' => 'tooltip'
                                    ]
                                );
                            },
                            'update' => function ($url, $model) {
                                return Html::a(
                                    '<i class="mdi mdi-pencil"></i>',
                                    $url,
                                    [
                                        'class' => 'btn btn-sm btn-warning',
                                        'title' => 'Edit User',
                                        'data-toggle' => 'tooltip'
                                    ]
                                );
                            },
                            'delete' => function($url, $model) {
                                return Html::a(
                                    '<i class="mdi mdi-delete"></i>', 
                                    $url, 
                                    [
                                        'class' => 'btn btn-sm btn-danger',
                                        'title' => 'Delete User',
                                        'data-toggle' => 'tooltip',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this user?',
                                            'method' => 'post',
                                        ],
                                    ]
                                );
                            },
                            'assign-role' => function($url, $model) {
                                return Html::a(
                                    '<i class="mdi mdi-account-convert"></i>', 
                                    ['assign-role', 'id' => $model->id], 
                                    [
                                        'class' => 'btn btn-sm btn-secondary',
                                        'title' => 'Assign Role',
                                        'data-toggle' => 'tooltip'
                                    ]
                                );
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<!-- Add tooltip initialization script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
.btn-sm {
    margin: 2px;
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
}

.table .btn-group .btn {
    margin: 0 2px;
}

/* Ensure consistent icon sizes */
.mdi {
    font-size: 1.1rem;
    vertical-align: middle;
}
</style>