<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = $model->name;
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

            <div class="mb-3">
                <?= Html::a(
                    '<i class="bi bi-arrow-left-circle-fill me-2 text-primary"></i> Back to List',
                    ['index'],
                    ['class' => 'btn btn-secondary', 'encode' => false]
                ) ?>
                <?= Html::a(
                    '<i class="bi bi-pencil-square me-2 text-white"></i> Update',
                    ['update', 'id' => $model->id],
                    ['class' => 'btn btn-warning', 'encode' => false]
                ) ?>
                <?= Html::a(
                    '<i class="bi bi-trash-fill me-2 text-white"></i> Delete',
                    ['delete', 'id' => $model->id],
                    [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this company?',
                            'method' => 'post',
                        ],
                        'encode' => false
                    ]
                ) ?>
            </div>

    <div class="mt-3">
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
        
        <?php if (Yii::$app->user->can('company.delete')): ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this company?',
                'method' => 'post',
            ],
        ]) ?>
        <?php endif; ?>
        
        <?= Html::a('Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
</div>
