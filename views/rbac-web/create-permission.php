<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;

$this->title = 'Create Permission';
$this->params['breadcrumbs'][] = ['label' => 'Roles & Permissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .permission-create .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .permission-create .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    .permission-create .icon-circle i {
        color: #000;
        font-size: 10px;
    }

    .permission-create .card {
        border: 0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .permission-create .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }

    .permission-create .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    /* Inputs */
    .permission-create .form-control,
    .permission-create textarea.form-control {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    .permission-create textarea.form-control {
        min-height: 100px;
    }

    .permission-create label {
        font-weight: 700;
        color: #4b4a4aff;
        margin-bottom: 4px;
    }

    .permission-create .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .permission-create .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }

    .permission-create .btn-primary {
        background-color: #1a73e8 !important;
        border-color: #1a73e8 !important;
    }

    .permission-create .btn-primary:hover {
        background-color: #155ab6 !important;
        border-color: #155ab6 !important;
    }
</style>

<div class="permission-create">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?= $this->render('_form', [
                'model' => $model,
                'buttonLabel' => 'Create Permission',
            ]) ?>

        </div>
    </div>
</div>
