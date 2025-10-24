<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use app\models\Users;
use Yii;

$this->title = 'All Users';
$this->params['breadcrumbs'][] = $this->title;

// Fetch all users
$dataProvider = new ActiveDataProvider([
    'query' => Users::find(),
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

                    // ✅ Added Role Column
                    [
                        'label' => 'Role',
                        'value' => function ($model) {
                            $roles = Yii::$app->authManager->getRolesByUser($model->id);
                            if (!empty($roles)) {
                                return implode(', ', array_keys($roles)); // Show multiple roles if any
                            }
                            return 'Not assigned';
                        },
                        'contentOptions' => ['class' => 'text-center text-secondary fw-semibold'],
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-pencil-square text-primary"></i>',
                                    ['update', 'id' => $model->id],
                                    ['title' => 'Edit']
                                );
                            },
                            'delete' => function ($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-trash-fill text-danger"></i>',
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
