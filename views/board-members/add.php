<?php

use app\models\BoardMembers;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Board Members'; // Changed to plural

?>

<style>
    /* === Styling unified with Committee Members === */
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

    ::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }

    /* Multiple select styling */
    .select2-container {
        width: 100% !important;
    }

    .select2-selection {
        min-height: 32px !important;
        padding: 2px 8px !important;
    }

    .select2-selection__choice {
        background-color: #e9ecef !important;
        border: 1px solid #ced4da !important;
        border-radius: 3px !important;
        margin-top: 3px !important;
    }

    .select2-selection__choice__remove {
        margin-right: 5px !important;
    }
</style>

<div class="board-member-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?php if (Yii::$app->user->can('board-member.create')): ?>
                <?php $form = ActiveForm::begin([
                    'id' => 'board-member-form',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'mb-3'],
                        'labelOptions' => ['class' => 'form-label'],
                        'errorOptions' => ['class' => 'text-danger small'],
                    ],
                ]); ?>

                <div class="row g-3">
                    <!-- Board Selection -->
                    <div class="col-md-6">
                        <label class="form-label">Board *</label>
                        <?= $form->field($model, 'board_id')->dropDownList(
                            $boards,
                            [
                                'prompt' => 'Select Board',
                                'class' => 'form-select',
                                'required' => true
                            ]
                        )->label(false) ?>
                    </div>

                    <!-- Multiple Users Selection -->
                    <div class="col-md-6">
                        <label class="form-label">Select Users *</label>
                        <?= Html::dropDownList(
                            'BoardMembers[user_id][]',
                            null,
                            $users,
                            [
                                'id' => 'user-select',
                                'multiple' => true,
                                'class' => 'form-control',
                                'required' => true,
                                'style' => 'height: auto !important; min-height: 32px;'
                            ]
                        ) ?>
                        <div class="text-muted small mt-1">
                            <i class="fa fa-info-circle"></i> Hold Ctrl (Cmd on Mac) to select multiple users
                        </div>
                    </div>
                </div>

                <!-- Optional: Add Select All functionality -->
                <div class="row mt-2">
                    <div class="col-md-6 offset-md-6">
                        <div class="form-check">
                            <?= Html::checkbox('select_all_users', false, [
                                'id' => 'select-all-users',
                                'class' => 'form-check-input'
                            ]) ?>
                            <?= Html::label('Select All Users', 'select-all-users', ['class' => 'form-check-label small']) ?>
                        </div>
                    </div>
                </div>

                <div class="form-group d-flex mt-3" style="gap: 8px;">
                    <?= Html::submitButton('Add Member', [
                        'class' => 'btn btn-outline-primary',
                        'style' => 'width:140px;'
                    ]) ?>

                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['index', 'board_id' => $model->board_id],
                        [
                            'class' => 'btn btn-outline-secondary',
                            'style' => 'width:140px;'
                        ]
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php
// JavaScript for Select All functionality and better UX
$this->registerJs(<<<JS
    // Select All functionality
    $('#select-all-users').on('change', function() {
        var selectBox = $('#user-select');
        if ($(this).is(':checked')) {
            selectBox.find('option').prop('selected', true);
        } else {
            selectBox.find('option').prop('selected', false);
        }
        selectBox.trigger('change'); // Trigger change event for any dependent logic
    });

    // Update Select All checkbox when manual selection changes
    $('#user-select').on('change', function() {
        var totalOptions = $(this).find('option').length;
        var selectedOptions = $(this).find('option:selected').length;
        $('#select-all-users').prop('checked', selectedOptions === totalOptions && totalOptions > 0);
    });

    // Form validation for multiple users
    $('#board-member-form').on('submit', function(e) {
        var selectedUsers = $('#user-select').val();
        if (!selectedUsers || selectedUsers.length === 0) {
            alert('Please select at least one user.');
            e.preventDefault();
            return false;
        }
        return true;
    });

    // Optional: Initialize Select2 for better UI (if you have Select2 installed)
    if (typeof $.fn.select2 !== 'undefined') {
        $('#user-select').select2({
            placeholder: 'Select one or more users',
            allowClear: true,
            width: '100%'
        });
    }
JS);
?>