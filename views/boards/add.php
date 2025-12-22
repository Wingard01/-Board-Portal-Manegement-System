<?php

use yii\helpers\Html;
use app\models\Company;

$this->title = 'Add Board';
$this->params['breadcrumbs'][] = ['label' => 'Boards', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for styling to match Add Company -->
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

    /* Circle behind icon */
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
        color: #000;
        font-size: 10px;
    }

    /* Input sizing */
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

    /* Make all form labels bold */
    label {
        font-weight: 700;
        /* or 600 if you want slightly lighter bold */
        color: #4b4a4aff;
        /* ensure good contrast */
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

    ::-webkit-input-placeholder {
        color: #6c757d !important;
    }

    :-ms-input-placeholder {
        color: #6c757d !important;
    }

    ::-ms-input-placeholder {
        color: #6c757d !important;
    }
</style>

<div class="board-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-plus"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Render the form -->
            <?= $this->render('_form', [
                'model' => $model,
                'companyList' => $companyList,
            ]) ?>


        </div>
    </div>
</div>