<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Department Member Details';
$this->params['breadcrumbs'][] = ['label' => 'Department Members', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="department-member-view">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="form-header">
                    <span class="icon-circle"><i class="fa fa-eye"></i></span>
                    <?= Html::encode($this->title) ?>
                </h4>
                <div>
                    <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this item?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
            </div>
            <hr class="double-line">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    [
                        'attribute' => 'user_id',
                        'value' => $model->userName,
                        'label' => 'User Name'
                    ],
                    [
                        'attribute' => 'department_id',
                        'value' => $model->departmentName,
                        'label' => 'Department'
                    ],
                    'role',
                    [
                        'attribute' => 'join_date',
                        'value' => $model->join_date ? date('F j, Y', strtotime($model->join_date)) : 'N/A'
                    ],
                    [
                        'attribute' => 'status',
                        'value' => function($model) {
                            return Html::tag('span', ucfirst($model->status), [
                                'class' => $model->status === 'active' ? 'badge badge-success' : 
                                          ($model->status === 'inactive' ? 'badge badge-danger' : 'badge badge-warning')
                            ]);
                        },
                        'format' => 'raw'
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>
        </div>
    </div>
</div>