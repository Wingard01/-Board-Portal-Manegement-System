<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Departments';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

            <div class="mb-3">
                <?= Html::a(
                    '<i class="bi bi-plus-circle-fill me-2 text-primary"></i> Add New Department',
                    ['add-department'],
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

                        'name',
                        'description:ntext',
                        [
                            'attribute' => 'company_id',
                            'label' => 'Company',
                            'value' => function ($model) {
                                return $model->company ? $model->company->name : 'N/A';
                            }
                        ],
                        [
                            'attribute' => 'department_head',
                            'label' => 'Department Head',
                            'value' => function ($model) {
                                return $model->departmentHead ? $model->departmentHead->username : 'N/A';
                            }
                        ],
                        'created_at',

                        [
                            'class' => 'yii\grid\ActionColumn',
                            'template' => '{update} {delete}',
                            'buttons' => [
                                'update' => function ($url, $model) {
                                    return Html::a(
                                        '<i class="bi bi-pencil-square text-primary"></i>',
                                        ['departments/update-department', 'id' => $model->id],
                                        ['title' => 'Edit', 'encode' => false]
                                    );
                                },
                                'delete' => function ($url, $model) {
                                    return Html::a(
                                        '<i class="bi bi-trash-fill text-primary"></i>',
                                        ['departments/delete-department', 'id' => $model->id],
                                        [
                                            'title' => 'Delete',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this department?',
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
