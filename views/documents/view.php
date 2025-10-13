<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */

$this->title = $model->file_name;
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card shadow p-4 mb-4">
    <h2 class="mb-3"><?= Html::encode($model->file_name) ?></h2>

    <table class="table table-bordered">
        <tr>
            <th>File Name</th>
            <td><?= Html::encode($model->file_name) ?></td>
        </tr>
        <tr>
            <th>Document Type</th>
            <td><?= Html::encode($model->document_type) ?></td>
        </tr>
        <tr>
            <th>Meeting</th>
            <td><?= $model->meeting ? Html::encode($model->meeting->title) : '-' ?></td>
        </tr>
        <tr>
            <th>Agenda Item</th>
            <td><?= $model->agendaItem ? Html::encode($model->agendaItem->title) : '-' ?></td>
        </tr>
        <tr>
            <th>Uploaded By</th>
            <td><?= $model->uploader ? Html::encode($model->uploader->username) : '-' ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= Html::encode($model->status) ?></td>
        </tr>
        <tr>
            <th>File Type</th>
            <td><?= Html::encode($model->file_type) ?></td>
        </tr>
        <tr>
            <th>File Size</th>
            <td><?= Html::encode($model->file_size) ?> bytes</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:Y-m-d H:i') ?></td>
        </tr>
        <tr>
            <th>Updated At</th>
            <td><?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at, 'php:Y-m-d H:i') : '-' ?></td>
        </tr>
        <tr>
            <th>File</th>
            <td>
                <?php if ($model->file_path): ?>
                    <?= Html::a('<i class="fas fa-download"></i> Download File', [$model->file_path], [
                        'class' => 'btn btn-success',
                        'target' => '_blank'
                    ]) ?>
                <?php else: ?>
                    <span class="text-muted">No File Available</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <div class="mt-3">
        <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
        <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this document?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
</div>

