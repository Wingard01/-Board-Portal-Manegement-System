<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Edit Board Member';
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
</style>

<div class="board-member-update">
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

                <!-- Board field -->
                <div class="col-md-6">
                    <label class="form-label">Board</label>

                    <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                        <?= $form->field($model, 'board_id')
                            ->dropDownList($boards, ['class' => 'form-select'])
                            ->label(false) ?>
                    <?php else: ?>
                        <!-- Readonly same as add.php -->
                        <input type="text" class="form-control"
                            value="<?= Html::encode($boards[$model->board_id] ?? '') ?>"
                            disabled>
                        <?= Html::hiddenInput('BoardMembers[board_id]', $model->board_id) ?>
                    <?php endif; ?>
                </div>

                <!-- User field -->
                <div class="col-md-6">
                    <?= $form->field($model, 'user_id')->dropDownList(
                        $users,
                        [
                            'prompt' => 'Select User',
                            'class' => 'form-select'
                        ]
                    ) ?>
                </div>

                <!-- Role field -->
                <!-- <div class="col-md-6">
                    < ?= $form->field($model, 'role')->dropDownList(
                        $roles,
                        [
                            'prompt' => 'Select Role',
                            'class' => 'form-select'
                        ]
                    ) ?>
                </div> -->

            </div>

            <div class="form-group d-flex mt-3" style="gap: 8px;">
    <?= Html::submitButton('<i class="fa fa-save"></i> Update', [
        'class' => 'btn btn-outline-primary',
        'style' => 'width:140px;'
    ]) ?>

    <?= Html::a(
        '<i class="fa fa-times"></i> Cancel',
        ['index', 'id' => $model->id], // board_member_id
        [
            'class' => 'btn btn-outline-secondary',
            'style' => 'width:140px;'
        ]
    ) ?>
</div>


            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>