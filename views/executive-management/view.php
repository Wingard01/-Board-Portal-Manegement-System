<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */

$this->title = $model->user ? $model->user->first_name . ' ' . $model->user->last_name : 'Executive';
$this->params['breadcrumbs'][] = ['label' => 'Executives', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="executive-management-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Back to list', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'user_id',
                'value' => $model->user ? $model->user->first_name . ' ' . $model->user->last_name : 'Unknown'
            ],
            'role',
            [
                'attribute' => 'department_id',
                'value' => $model->department ? $model->department->name : '-'
            ],
            'start_date',
            'end_date',
            [
                'attribute' => 'is_active',
                'value' => $model->is_active ? 'Yes' : 'No'
            ],
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
