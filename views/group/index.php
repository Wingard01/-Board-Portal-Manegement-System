<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $companies app\models\Company[] */
/* @var $group app\models\Group */

$this->title = 'Companies under ' . $group->name;
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['group/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="company-list">

    <h4><?= Html::encode($this->title) ?></h4>

    <?= Html::a('Add Another Company', ['company/add', 'group_id' => $group->id], ['class' => 'btn btn-outline-primary mb-3']) ?>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Company</th>
                <th>Parent</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($companies as $company): ?>
            <tr>
                <td><?= Html::encode($company->name) ?></td>
                <td>
                    <?= $company->parent_id ? Html::encode($company->parent->name) : '-' ?>
                </td>
                <td>
                    <?= Html::encode($company->contact_email) ?><br>
                    <?= Html::encode($company->contact_phone) ?>
                </td>
                <td><?= Html::encode($company->status) ?></td>
                <td>
                    <?= Html::a('View', ['view', 'id' => $company->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    <?= Html::a('Update', ['update', 'id' => $company->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
