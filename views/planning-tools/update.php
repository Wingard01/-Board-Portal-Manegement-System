<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */

$this->title = 'Update Planning Tool';
$this->params['breadcrumbs'][] = ['label' => 'All Planning Tools', 'url' => ['all-tools']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line and form header -->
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

    /* Make all form labels bold */
    label {
        font-weight: 700;
        /* or 600 if you want slightly lighter bold */
        color: #4b4a4aff;
        /* ensure good contrast */
    }
    
    .form-header i {
        color: rgb(10, 12, 14);
        font-size: 1.1rem;
    }

    /* Circle behind the icon */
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

    /* Icon itself */
    .icon-circle i {
        color: #000;
        font-size: 10px;
    }

    /* Input and Select height adjustments */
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

    ::-webkit-input-placeholder { color: rgb(110, 137, 160) !important; }
    :-ms-input-placeholder { color: #6c757d !important; }
    ::-ms-input-placeholder { color: #6c757d !important; }
</style>

<div class="planning-tools-update">

    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <!-- Title with edit icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fas fa-pen-to-square"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Render shared _form -->
                <?= $this->render('_form', [
                    'model' => $model,
                ]) ?>

            </div>
        </div>
    </div>

</div>
