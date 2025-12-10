<?php

use yii\helpers\Html;

$this->title = 'Add Committee Member';
$this->params['breadcrumbs'][] = ['label' => 'Committee Members', 'url' => ['index']];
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
        color: #000;
        font-size: 10px;
    }

    label {
        font-weight: 700;
        color: #4b4a4aff;
    }

    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        min-height: 100px !important;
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

<div class="committee-member-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?= $this->render('_form', [
                'model' => $model,
                'committees' => $committees,
                'users' => $users,
                'roles' => $roles,
            ]) ?>

            <?php
            // In committee-members/add.php or _form.php, add:
            ?>
            <!-- Optional: Add more members or finish -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="form-check">
                        <?= Html::checkbox('add_another', false, [
                            'id' => 'add-another',
                            'class' => 'form-check-input'
                        ]) ?>
                        <?= Html::label('Add another member', 'add-another', [
                            'class' => 'form-check-label',
                            'style' => 'font-weight: 600;'
                        ]) ?>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    // Handle the checkbox
                    $('#committee-member-form').on('submit', function(e) {
                        if ($('#add-another').is(':checked')) {
                            // Don't redirect to finish
                            $(this).append('<input type="hidden" name="stay_on_page" value="1">');
                        }
                    });
                });
            </script>
        </div>
    </div>
</div>