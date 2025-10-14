<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Department Members';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

            <div class="mb-3">
                <?= Html::a(
                    '<i class="bi bi-plus-circle-fill me-2 text-primary"></i> Add New Member',
                    ['add-member'],
                    ['class' => 'btn btn-success', 'encode' => false]
                ) ?>
            </div>

            <!-- Responsive table wrapper -->
            <div class="table-responsive">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'tableOptions' => ['class' => 'table table-striped table-bordered'],
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],

                        [
                            'attribute' => 'department_id',
                            'label' => 'Department',
                            'value' => function ($model) {
                                return $model->department ? $model->department->name : 'N/A';
                            }
                        ],
                        [
                            'attribute' => 'user_id',
                            'label' => 'User',
                            'value' => function ($model) {
                                return $model->user ? $model->user->username : 'N/A';
                            }
                        ],
                        [
<<<<<<< HEAD
                            'attribute' => 'role_id',
                            'label' => 'Role',
                            'value' => function ($model) {
                                return $model->role ? $model->role->name : 'N/A';
                            }
                        ],
=======
                            'attribute' => 'roleName',
                            'label' => 'Role',
                            'value' => function ($model) {
                                return $model->roleName ?: 'N/A';
                            }
                        ],
                        
>>>>>>> roles_permissions
                        'created_at',

                        [
                            'class' => 'yii\grid\ActionColumn',
                            'template' => '{update} {delete}',
                            'buttons' => [
                                'update' => function ($url, $model) {
                                    return Html::a(
                                        '<i class="bi bi-pencil-square text-primary"></i>',
                                        ['department-members/update-member', 'id' => $model->id],
                                        ['title' => 'Edit', 'encode' => false]
                                    );
                                },
                                'delete' => function ($url, $model) {
                                    return Html::a(
                                        '<i class="bi bi-trash-fill text-primary"></i>',
                                        ['department-members/delete-member', 'id' => $model->id],
                                        [
                                            'title' => 'Delete',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to remove this member from this department?',
                                                'method' => 'post',
                                            ],
                                            'encode' => false
                                        ]
                                    );
                                },
                            ],
                        ],
                    ],
                ]); ?>
            </div> <!-- /.table-responsive -->

        </div>
    </div>
</div>
