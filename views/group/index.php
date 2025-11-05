<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $companies app\models\Company[] */
/* @var $group app\models\Group */

$this->title = 'Companies under ' . $group->name;
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['group/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="company-list container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><?= Html::encode($this->title) ?></h4>
        <?= Html::a(
            '<i class="fa fa-plus"></i> Add Another Company',
            ['company/add', 'group_id' => $group->id],
            ['class' => 'btn btn-outline-primary']
        ) ?>
    </div>

    <table class="table table-hover table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Company</th>
                <th>Parent Company</th>
                <th>Contact Details</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($companies as $company): ?>
            <tr>
                <td><?= Html::encode($company->name) ?></td>

                <!-- ✅ Fixed parent relation name -->
                <td>
                    <?= $company->parent_id && $company->parentCompany
                        ? Html::encode($company->parentCompany->name)
                        : '-' ?>
                </td>

                <td>
                    <?= Html::encode($company->contact_email ?: '-') ?><br>
                    <?= Html::encode($company->contact_phone ?: '-') ?>
                </td>

                <td><?= Html::encode($company->status ?: 'Active') ?></td>

                <td class="text-center">
                    <?= Html::a('View', ['company/view', 'id' => $company->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    <?= Html::a('Update', ['company/update', 'id' => $company->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
