<?php

use yii\helpers\Html;
use app\models\Company;

$this->title = 'Companies under ' . $group->name;
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['group/index']];
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.company-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.company-index .fa-building {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.company-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.company-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.company-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 4px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.company-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table */
.company-index table {
    font-size: 0.9rem;
}
.company-index .table th {
    background-color: #f8f9fa;
    font-weight: 600;
}
.company-index td {
    padding-left: 1.35rem !important;
}

/* Card */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
CSS;
$this->registerCss($css);
?>

<div class="company-index shadow-card">
    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-building"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col text-end">
            <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Company', ['company/add', 'group_id' => $group->id], [
                'class' => 'btn btn-primary'
            ]) ?>
            <?= Html::a('<i class="fa fa-users"></i>&nbsp;&nbsp;Add Group Members', ['company-members/add'], [
                'class' => 'btn btn-primary ml-2'
            ]) ?>
        </div>
    </div>

    <div class="table-responsive mt-2">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th><i class="fa fa-industry"></i> Company</th>
                    <th><i class="fa fa-sitemap"></i> Parent Company</th>
                    <th><i class="fa fa-envelope"></i> Contact Details</th>
                    <th><i class="fa fa-toggle-on"></i> Status</th>
                    <th class="text-center"><i class="fa fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= Html::encode($company->name) ?></td>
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
                            <?= Html::a('<i class="fa fa-eye action-icon"></i>', ['company/view', 'id' => $company->id], ['title' => 'View']) ?>
                            <?= Html::a('<i class="fa fa-pen action-icon"></i>', ['company/update', 'id' => $company->id], ['title' => 'Edit']) ?>
                            <?= Html::a('<i class="fa fa-trash action-icon"></i>', ['company/delete', 'id' => $company->id], [
                                'title' => 'Delete',
                                'class' => 'text-danger',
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