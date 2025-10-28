<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = 'Add Company';
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line -->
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

    /* Circle behind the icon */
    .icon-circle {
        background-color: #fff;
        /* white circle */
        border: 2px solid #000;
        /* optional subtle outline if you want */
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    /* The plus sign itself */
    .icon-circle i {
        color: #000;
        /* black plus */
        font-size: 10px;
    }

    /* Reduce height of all inputs and selects */
    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        /* smaller height */
        padding: 4px 8px !important;
        /* tighter padding */
        font-size: 0.9rem;
        /* slightly smaller text */
    }

    /* Keep description textarea as-is */
    textarea.form-control {
        height: auto !important;
        min-height: 100px;
        /* keep enough space for typing */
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
        /* keep buttons on the left */
        gap: 8px;
        /* small space between them */
    }

    .form-group.d-flex .btn {
        width: 140px;
        /* equal, not too wide */
        text-align: center;
    }

    /* Make all placeholder text gray */
    ::placeholder {
        color: #6c757d !important;
        /* muted gray tone */
        opacity: 1 !important;
        /* ensure visibility */
    }

    /* For compatibility across browsers */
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


<div class="company-create">

    <div class="letter">
        <!-- Card container -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-plus"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line under title -->
                <hr class="double-line">

                <!-- Render the form -->
                <?= $this->render('_form', [
                    'model' => $model,
                ]) ?>

            </div>
        </div>
    </div>

</div>