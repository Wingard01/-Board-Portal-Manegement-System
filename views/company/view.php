<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.company-view h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.company-view .fa-building {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 12px;
    position: relative;
}
.double-line::after {
    content: '';
    display: block;
    width: 100%;
    border-top: 2px solid #1a73e8;
    position: absolute;
    top: 3px;
    left: 0;
}
.btn-custom { font-size: 0.90rem; font-weight: 600; padding: 6px 14px; display: inline-flex; align-items: center; gap: 6px; }
.btn-primary-custom { background-color: #1a73e8; border-color: #1a73e8; color: #fff; }
.btn-primary-custom:hover { background-color: #155ab6; border-color: #155ab6; }
.btn-secondary-custom { background-color: #fff; border: 2px solid #1a73e8; color: #1a73e8; }
.btn-secondary-custom:hover { background-color: #1a73e8; color: #fff; }
.detail-table { width: 100%; border-collapse: collapse; }
.detail-table tr:nth-child(even) { background-color: #f7f9fc; }
.detail-table td.label { width: 400px; font-weight: 600; color: #000; padding: 12px 20px 12px 15px; vertical-align: top; }
.detail-table td.value { padding: 12px 15px; color: #0a0c0e; }
CSS;
$this->registerCss($css);

// Determine company type badges
$hasParent = !empty($model->parent_id);
$hasChildren = !empty($model->subsidiaries); // your model relation

$companyTypeBadges = '';
if ($hasParent && $hasChildren) {
    $companyTypeBadges = '<span class="badge bg-primary">Parent</span> 
                          <span class="badge bg-secondary">Subsidiary</span>';
} elseif ($hasChildren) {
    $companyTypeBadges = '<span class="badge bg-primary">Parent</span>';
} elseif ($hasParent) {
    $companyTypeBadges = '<span class="badge bg-secondary">Subsidiary</span>';
} else {
    $companyTypeBadges = '<span class="badge bg-dark">Independent</span>';
}

// Get subsidiaries/branches
$branches = $model->subsidiaries;
$branchesCount = count($branches);
?>

<div class="company-view">

    <h4><i class="fa fa-building"></i> <?= Html::encode($this->title) ?> <?= $companyTypeBadges ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2">
        <?= Html::a('<i class="bi bi-arrow-left-circle-fill me-1"></i> Back to List', ['index'], ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]) ?>
        <?= Html::a('<i class="bi bi-pencil-square me-1"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-warning-custom btn-custom']) ?>
        <?php if (Yii::$app->user->can('company.delete')): ?>
            <?= Html::a('<i class="bi bi-trash-fill me-1"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger-custom btn-custom',
                'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
            ]) ?>
        <?php endif; ?>

    </div>


    <table class="detail-table">
        <tr>
            <td class="label">Registration Number:</td>
            <td class="value"><?= Html::encode($model->registration_number) ?></td>
        </tr>
        <tr>
            <td class="label">Tax ID:</td>
            <td class="value"><?= Html::encode($model->tax_id) ?></td>
        </tr>
        <tr>
            <td class="label">Industry:</td>
            <td class="value"><?= Html::encode($model->industry) ?></td>
        </tr>
        <tr>
            <td class="label">Headquarters:</td>
            <td class="value"><?= Html::encode($model->headquarters) ?></td>
        </tr>
        <tr>
            <td class="label">Contact Phone:</td>
            <td class="value"><?= Html::encode($model->contact_phone) ?></td>
        </tr>
        <tr>
            <td class="label">Contact Email:</td>
            <td class="value"><?= Html::encode($model->contact_email) ?></td>
        </tr>
        <tr>
            <td class="label">Website:</td>
            <td class="value"><?= Html::encode($model->website) ?></td>
        </tr>
        <tr>
            <td class="label">Company Size:</td>
            <td class="value"><?= Html::encode($model->size) ?> employees</td>
        </tr>
        <tr>
            <td class="label">Incorporation Date:</td>
            <td class="value"><?= Html::encode($model->incorporation_date) ?></td>
        </tr>
        <tr>
            <td class="label">Status:</td>
            <td class="value"><?= Html::encode($model->status) ?></td>
        </tr>
        <tr>
            <td class="label">Parent Company:</td>
            <td class="value">
                <?php if ($hasParent): ?>
                    <?=Html::encode($model->parentCompany->name) ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <td class="label">Subsidiaries:</td>
            <td class="value">
                <?php if ($branchesCount > 0): ?>
                    <?= Html::a($branchesCount . ' Subsidiary(s)', ['subsidiaries', 'id' => $model->id], ['class' => 'text-decoration-underline']) ?>
                <?php else: ?>
                    0
                <?php endif; ?>
            </td>
        </tr>


        <tr>
            <td class="label">Description:</td>
            <td class="value"><?= Html::encode($model->description) ?></td>
        </tr>
    </table>

</div>