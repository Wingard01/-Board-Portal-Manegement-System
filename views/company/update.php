<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = 'Update Company';
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line and form header (same as add.php) -->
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
        background-color: #fff; /* white circle */
        border: 2px solid #000; 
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
        font-size: 10px;
    }

    /* Reduce height of all inputs and selects */
    .form-control:not(textarea),
    .form-select {
        height: 32px !important;          
        padding: 4px 8px !important;      
        font-size: 0.9rem;                
    }

    /* Make all form labels bold */
    label {
        font-weight: 700;
        /* or 600 if you want slightly lighter bold */
        color: #4b4a4aff;
        /* ensure good contrast */
    }
    /* Keep description textarea as-is */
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

    /* Make all placeholder text gray */
    ::placeholder {
        color: #6c757d !important;   
        opacity: 1 !important;       
    }

    /* For compatibility across browsers */
    ::-webkit-input-placeholder { color:rgb(110, 137, 160) !important; }
    :-ms-input-placeholder { color: #6c757d !important; }
    ::-ms-input-placeholder { color: #6c757d !important; }
</style>

<div class="company-update">

    <div class="letter">
        <!-- Card container -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                    <i class="fas fa-pen-to-square"></i>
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
