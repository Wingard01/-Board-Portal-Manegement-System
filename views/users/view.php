<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use app\models\Users;

$this->title = 'All User';
$this->params['breadcrumbs'][] = $this->title;

// Fetch all users
$dataProvider = new ActiveDataProvider([
    'query' => Users::find()->with('role'),
    'pagination' => [
        'pageSize' => 10,
    ],
]);
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

              <div class="mb-3">
                  <?= Html::a('<i class="bi bi-person-plus-fill me-2 text-primary"></i> Add New User',  ['add-user'], ['class' => 'btn btn-success', 'encode' => false] ) ?>
                 </div>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-striped table-bordered'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'username',
                    'email',
                    
                    [
                        'attribute' => 'role_id',
                        'label' => 'Role',
                        'value' => function($model) {
                            return $model->role ? $model->role->name : 'Not assigned';
                        }
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-pencil-square text-primary"></i>', // Bootstrap pencil icon
                                    ['update', 'id' => $model->id],
                                    ['title' => 'Edit']
                                );
                            },
                            'delete' => function($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-trash-fill text-primary"></i>', // Bootstrap trash icon
                                    ['delete', 'id' => $model->id],
                                    [
                                        'title' => 'Delete',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this user?',
                                            'method' => 'post',
                                        ],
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
