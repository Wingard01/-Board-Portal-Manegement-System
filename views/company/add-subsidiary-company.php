<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Company */
/* @var $disableGroupSelect bool */

$this->title = 'Add Subsidiary Company';
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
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

    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-header i {
        color: rgb(10, 12, 14);
        font-size: 1.1rem;
    }

    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    .icon-circle i {
        font-size: 10px;
        color: #000;
    }

    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        height: auto !important;
        min-height: 100px;
    }

    label {
        font-weight: 700;
        color: #4b4a4a;
    }

    .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }

    ::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }
</style>

<div class="company-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-building"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <!-- Instruction -->
            <p class="text-muted mb-3">
                Please add a subsidiary or company under the group you just created. You can skip if you wish to add later.
            </p>

            <!-- Render the shared company form -->
            <?= $this->render('_form', [
                'model' => $model,
                'disableGroupSelect' => true, // disables the group dropdown
            ]) ?>

            <!-- Skip button -->
            <div class="mt-3">
                <?= Html::a('<i class="fa fa-forward"></i> Skip for Now', ['company/index'], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>
            </div>

        </div>
    </div>
</div>
