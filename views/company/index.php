<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $companies app\models\Company[] */

$this->title = 'Companies';
?>
<h1><?= Html::encode($this->title) ?></h1>
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="fw-bold text-primary mb-4">Companies</h3>

            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Company Name</th>
                        <th>Industry</th>
                        <th>Contact Email</th>
                        <th>Website</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= Html::encode($company->id) ?></td>
                        <td><?= Html::encode($company->name) ?></td>
                        <td><?= Html::encode($company->industry) ?></td>
                        <td><?= Html::encode($company->contact_email) ?></td>
                        <td>
                            <?php if ($company->website): ?>
                                <?= Html::a($company->website, $company->website, ['target' => '_blank']) ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= Html::a('View', ['view', 'id' => $company->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            <?= Html::a('Update', ['update', 'id' => $company->id], ['class' => 'btn btn-sm btn-warning']) ?>
                            <?= Html::a('Delete', ['delete', 'id' => $company->id], [
                                'class' => 'btn btn-sm btn-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this company?',
                                    'method' => 'post',
                                ],
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
