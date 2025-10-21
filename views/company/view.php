<?php
use yii\helpers\Html;

/* @var $model app\models\Company */
$this->title = $model->name;
?>

<div class="card shadow p-4 mb-4">
    <h2 class="mb-3"><?= Html::encode($model->name) ?></h2>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td><?= Html::encode($model->id) ?></td>
        </tr>
        <tr>
            <th>Registration Number</th>
            <td><?= Html::encode($model->registration_number) ?></td>
        </tr>
        <tr>
            <th>Tax ID</th>
            <td><?= Html::encode($model->tax_id) ?></td>
        </tr>
        <tr>
            <th>Industry</th>
            <td><?= Html::encode($model->industry) ?></td>
        </tr>
        <tr>
            <th>Headquarters</th>
            <td><?= Html::encode($model->headquarters) ?></td>
        </tr>
        <tr>
            <th>Contact Phone</th>
            <td><?= Html::encode($model->contact_phone) ?></td>
        </tr>
        <tr>
            <th>Contact Email</th>
            <td><?= Html::encode($model->contact_email) ?></td>
        </tr>
        <tr>
            <th>Website</th>
            <td><?= $model->website ? Html::a($model->website, $model->website, ['target'=>'_blank']) : '-' ?></td>
        </tr>
        <tr>
            <th>Logo</th>
            <td>
                <?php if ($model->logo): ?>
                    <?= Html::img($model->logo, ['width' => '120', 'class' => 'img-thumbnail']) ?>
                <?php else: ?>
                    <span class="text-muted">No Logo</span>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>Description</th>
            <td><?= nl2br(Html::encode($model->description)) ?></td>
        </tr>
        <tr>
            <th>Company Size</th>
            <td><?= Html::encode($model->size) ?></td>
        </tr>
        <tr>
            <th>Incorporation Date</th>
            <td><?= Html::encode($model->incorporation_date) ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= Html::encode($model->status) ?></td>
        </tr>
        <tr>
            <th>Created At</th>
            <td><?= Html::encode($model->created_at) ?></td>
        </tr>
        <tr>
            <th>Updated At</th>
            <td><?= Html::encode($model->updated_at) ?></td>
        </tr>
    </table>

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

