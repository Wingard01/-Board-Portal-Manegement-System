<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Committee */
/* @var $companyName string */
/* @var $departments array */
/* @var $company_id int */ // ✅ Add this

$this->title = 'Add Committee';
$this->params['breadcrumbs'][] = ['label' => 'Committees', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line and form header (same as board add/edit) -->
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
        color: #4b4a4aff;
    }

    .form-header i {
        font-size: 1.1rem;
        color: rgb(10, 12, 14);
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

<div class="committee-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header with plus icon -->
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Render shared _form.php -->
            <?= $this->render('_form', [
                'model' => $model,
                'boards' => $boards,           // board selection
                'company_id' => $company_id,
                'companyName' => $companyName,
                'isSuperAdmin' => $isSuperAdmin,
                'next' => $next,
                'companyList' => $companyList,
            ]) ?>

            <!-- Optional: Continue to add committee members -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="form-check">
                        <?= Html::checkbox('continue_to_members', false, [
                            'id' => 'continue-to-members',
                            'class' => 'form-check-input'
                        ]) ?>
                        <?= Html::label('Continue to add members to this committee', 'continue-to-members', [
                            'class' => 'form-check-label',
                            'style' => 'font-weight: 600;'
                        ]) ?>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    // Handle the checkbox
                    $('#committee-form').on('submit', function(e) {
                        if ($('#continue-to-members').is(':checked')) {
                            // Add hidden input to indicate next step
                            $(this).append('<input type="hidden" name="next" value="committee-members">');
                        }
                    });
                });
            </script>
        </div>
    </div>
</div>