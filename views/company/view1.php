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

/* Double line under header */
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

/* Buttons like index page */
.btn-custom {
    font-size: 0.90rem;
    font-weight: 600;
    padding: 6px 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-primary-custom {
    background-color: #1a73e8;
    border-color: #1a73e8;
    color: #fff;
}
.btn-primary-custom:hover {
    background-color: #155ab6;
    border-color: #155ab6;
}

.btn-secondary-custom {
    background-color: #fff;
    border: 2px solid #1a73e8;
    color: #1a73e8;
}
.btn-secondary-custom:hover {
    background-color: #1a73e8;
    color: #fff;
}

.btn-warning-custom {
    background-color: #f59e0b;
    border-color: #f59e0b;
    color: #fff;
}
.btn-warning-custom:hover {
    background-color: #d97706;
    border-color: #d97706;
}

.btn-danger-custom {
    background-color: #dc2626;
    border-color: #dc2626;
    color: #fff;
}
.btn-danger-custom:hover {
    background-color: #b91c1c;
    border-color: #b91c1c;
}

.detail-table {
    width: 100%;
    border-collapse: collapse;
}

.detail-table tr:nth-child(even) {
    background-color: #f7f9fc; /* pale row color */
}

.detail-table td.label {
    width: 400px;         /* increase label column width */
    font-weight: 600;
    color: #000;          /* label in black */
    padding: 12px 20px 12px 15px;  /* top/right/bottom/left */
    vertical-align: top;
}

.detail-table td.value {
    padding: 12px 15px;
    color: #0a0c0e;
}

.company-view .row > .col-md-6 {
    position: relative;
    padding-right: 2rem; /* give some space for the line */
}

.company-view .row > .col-md-6:first-child::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0; /* place line at the edge of first column */
    width: 0.5px; /* line thickness */
    height: 100%;
    background-color: #fff; /* subtle transparent line */
}


CSS;

$this->registerCss($css);
?>

<div class="company-view">

    <h4><i class="fa fa-building"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2">

        <?= Html::a('<i class="bi bi-arrow-left-circle-fill me-1"></i> Back to List', ['index'], ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]) ?>

        <?= Html::a(
            '<i class="bi bi-pencil-square me-1"></i> Update',
            ['update', 'id' => $model->id],
            [
                'class' => 'btn btn-warning-outline btn-custom',
                'encode' => false,
                'style' => '
            background-color: #fff;
            color: #f59e0b;
            border: 2px solid #f59e0b;
            font-weight: 600;
            transition: all 0.3s ease;
        ',
                'onmouseover' => "this.style.backgroundColor='#f59e0b'; this.style.color='#fff';",
                'onmouseout' => "this.style.backgroundColor='#fff'; this.style.color='#f59e0b';",
            ]
        ) ?>


        <?php if (Yii::$app->user->can('company.delete')): ?>
            <?= Html::a(
                '<i class="bi bi-trash-fill me-1"></i> Delete',
                ['delete', 'id' => $model->id],
                [
                    'class' => 'btn btn-danger-outline btn-custom',
                    'encode' => false,
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this company?',
                        'method' => 'post',
                    ],
                    'style' => '
            background-color: #fff;
            color: #dc2626;
            border: 2px solid #dc2626;
            font-weight: 600;
            transition: all 0.3s ease;
        ',
                    'onmouseover' => "this.style.backgroundColor='#dc2626'; this.style.color='#fff';",
                    'onmouseout' => "this.style.backgroundColor='#fff'; this.style.color='#dc2626';",
                ]
            ) ?>

        <?php endif; ?>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label" style="position: relative;">
                Registration Number:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color:#fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->registration_number) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Tax ID:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->tax_id) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Industry:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->industry) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Headquarters:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->headquarters) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Contact Phone:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->contact_phone) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Contact Email:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->contact_email) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Website:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->website) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Company Size:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->size) ?> employees</td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Incorporation Date:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->incorporation_date) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Status:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->status) ?></td>
        </tr>
        <tr>
            <td class="label" style="position: relative;">
                Description:
                <span style="position: absolute; top:0; bottom:0; right:0; width:1px; background-color: #fff;"></span>
            </td>
            <td class="value"><?= Html::encode($model->description) ?></td>
        </tr>
    </table>


</div>