<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Edit Board Members'; // Changed to plural
?>

<style>
    /* === Same styling as add view === */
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

    /* Select2 styling if you use it */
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

<div class="board-member-edit">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-pen"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?php $form = ActiveForm::begin([
                'id' => 'board-member-edit-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-3'],
                    'labelOptions' => ['class' => 'form-label'],
                    'errorOptions' => ['class' => 'text-danger small'],
                ],
            ]); ?>

            <div class="row g-3">
                <!-- Board selection -->
                <div class="col-md-6">
                    <label class="form-label">Board *</label>
                    <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                        <?= $form->field($model, 'board_id')
                            ->dropDownList($boards, [
                                'prompt' => 'Select Board',
                                'class' => 'form-select',
                                'required' => true
                            ])->label(false) ?>
                    <?php else: ?>
                        <input type="text" class="form-control"
                               value="<?= Html::encode($boards[$model->board_id] ?? '') ?>" disabled>
                        <?= Html::hiddenInput('BoardMembers[board_id]', $model->board_id) ?>
                    <?php endif; ?>
                </div>

                <!-- User multi-select with existing members pre-selected -->
                <div class="col-md-6">
                    <label class="form-label">Select Users *</label>
                    
                    <!-- Optional: Select All checkbox -->
                    <!-- <div class="form-check mb-2">
                        < ?= Html::checkbox('select_all', false, [
                            'id' => 'select-all-users',
                            'class' => 'form-check-input'
                        ]) ?>
                        <label class="form-check-label small" for="select-all-users">
                            Select All Users
                        </label>
                    </div> -->
                    
                    <?= Html::dropDownList(
                        'BoardMembers[user_id][]',
                        $selectedUserIds, // This should be an ARRAY of existing member user IDs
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
                        <i class="fa fa-info-circle"></i> Hold Ctrl (Cmd on Mac) and select other users. </br>
                        <span class="text-warning">
                            <i class="fa fa-exclamation-triangle"></i> Existing board members are already selected.
                        </span>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="form-group d-flex mt-3" style="gap: 8px;">
                <?= Html::submitButton('<i class="fa fa-save"></i> Update Members', [
                    'class' => 'btn btn-outline-primary',
                    'style' => 'width:140px;'
                ]) ?>
                <?= Html::a('<i class="fa fa-times"></i> Cancel', Yii::$app->request->referrer ?: ['index'], [
                    'class' => 'btn btn-outline-secondary',
                    'style' => 'width:140px;'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// JavaScript for Select All functionality and validation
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

    // Form validation for multiple users
    $('#board-member-edit-form').on('submit', function(e) {
        var selectedUsers = $('#user-select').val();
        if (!selectedUsers || selectedUsers.length === 0) {
            alert('Please select at least one user. Existing board members will be lost if you deselect all.');
            e.preventDefault();
            return false;
        }
        
        // Optional: Warn if deselecting all existing members
        var existingCount = $('.existing-member').length; // If you mark existing members with a class
        if (existingCount > 0 && selectedUsers.length < existingCount) {
            if (!confirm('You are about to remove some existing board members. Continue?')) {
                e.preventDefault();
                return false;
            }
        }
        return true;
    });

    // Optional: Initialize Select2 for better UI
    if (typeof $.fn.select2 !== 'undefined') {
        $('#user-select').select2({
            placeholder: 'Select one or more users',
            allowClear: false, // Don't allow clear all since we need at least one
            width: '100%'
        });
    }
    
    // Mark existing members visually (optional)
    $('#user-select option:selected').addClass('existing-member');
JS);
?>