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

            <!-- Responsive table wrapper -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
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
            </div> <!-- /.table-responsive -->

        </div>
    </div>
</div>
