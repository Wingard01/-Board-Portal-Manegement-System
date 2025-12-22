<?php

use yii\helpers\Html;

$this->title = 'Add Board Members';
?>

<style>
    /* Same styling as add view */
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
    #user-select {
        height: auto !important;
        min-height: 32px;
    }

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

    .info-box {
        background-color: #f8f9fa;
        border-left: 4px solid #1a73e8;
        padding: 10px 15px;
        margin-bottom: 15px;
        border-radius: 4px;
    }
</style>

<div class="board-member-ad">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-user-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <!-- <div class="info-box">
                <i class="fa fa-info-circle text-primary"></i>
                <small>
                    <strong>Smart Add:</strong> Existing board members are already selected below.
                    You can see who's already in the board while adding new members.
                </small>
            </div> -->

            <?php if (Yii::$app->user->can('board-member.create')): ?>
                <?php $form = \yii\widgets\ActiveForm::begin([
                    'id' => 'board-member-ad-form',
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
                                'required' => true,
                                'id' => 'board-select',
                            ]
                        )->label(false) ?>
                    </div>

                    <!-- Multiple Users Selection with existing members pre-selected -->
                    <div class="col-md-6">
                        <label class="form-label">Select Users *</label>

                        <!-- Select All checkbox -->
                        <!-- <div class="form-check mb-2">
                            < ?= Html::checkbox('select_all', false, [
                                'id' => 'select-all-users',
                                'class' => 'form-check-input'
                            ]) ?>
                            <label class="form-check-label small" for="select-all-users">
                                Select/Deselect All Users
                            </label>
                        </div> -->

                        <?= Html::dropDownList(
                            'BoardMembers[user_id][]',
                            $selectedUserIds, // Pre-select existing members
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
                            <i class="fa fa-info-circle"></i> 
                            Existing board members are pre-selected. Hold Ctrl (Cmd on Mac) to select/deselect multiple users.
                        </div>
                    </div>
                </div>

                <div class="form-group d-flex mt-3" style="gap: 8px;">
                    <?= Html::submitButton('<i class="fa fa-user-plus"></i> Add Member(s)', [
                        'class' => 'btn btn-outline-primary',
                        'style' => 'width:160px;'
                    ]) ?>

                    <?php
                    // Fix: Store array_values in a variable first
                    $selectedValues = !empty($selectedUserIds) ? array_values($selectedUserIds) : [];
                    $editUrl = !empty($selectedValues) && $model->board_id ?
                        ['edit', 'id' => reset($selectedValues)] : '#';
                    ?>

                    <!-- <b?= Html::a(
                        '<i class="fa fa-edit"></i> Edit All Members',
                        $editUrl,
                        [
                            'class' => 'btn btn-outline-secondary' . (empty($selectedUserIds) ? ' disabled' : ''),
                            'style' => 'width:160px;',
                            'onclick' => empty($selectedUserIds) ? 'return false;' : '',
                        ]
                    ) ?> -->

                    <?= Html::a('<i class="fa fa-times"></i> Cancel', Yii::$app->request->referrer ?: ['index'], [
                        'class' => 'btn btn-outline-secondary',
                        'style' => 'width:140px;'
                    ]) ?>
                </div>

                <?php \yii\widgets\ActiveForm::end(); ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php
// JavaScript for Select All functionality
$this->registerJs(<<<JS
    // Select All functionality
    $('#select-all-users').on('change', function() {
        var selectBox = $('#user-select');
        if ($(this).is(':checked')) {
            selectBox.find('option').prop('selected', true);
        } else {
            selectBox.find('option').prop('selected', false);
        }
        selectBox.trigger('change');
    });

    // Update Select All checkbox when manual selection changes
    $('#user-select').on('change', function() {
        var totalOptions = $(this).find('option').length;
        var selectedOptions = $(this).find('option:selected').length;
        $('#select-all-users').prop('checked', selectedOptions === totalOptions && totalOptions > 0);
    });

    // Form validation
    $('#board-member-ad-form').on('submit', function(e) {
        var selectedUsers = $('#user-select').val();
        if (!selectedUsers || selectedUsers.length === 0) {
            alert('Please select at least one user.');
            e.preventDefault();
            return false;
        }
        return true;
    });

    // Reload users when board changes (optional)
    $('#board-select').on('change', function() {
        var boardId = $(this).val();
        if (boardId) {
            window.location.href = '/board-members/ad?board_id=' + boardId;
        }
    });

    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
        $('#user-select').select2({
            placeholder: 'Select one or more users',
            allowClear: false,
            width: '100%'
        });
    }
    
    // Mark existing members visually
    $('#user-select option:selected').addClass('text-success');
    $('#user-select option:selected').prepend('✓ ');
JS);
?>