<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="committee-members-form">

    <?php $form = ActiveForm::begin([
        'id' => 'committee-member-form',
        'options' => ['data-pjax' => true],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'options' => ['class' => 'mb-3'],
            'labelOptions' => ['class' => 'form-label'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <!-- Committee -->
    <?= $form->field($model, 'committee_id')->dropDownList(
        $committees,
        ['prompt' => 'Select Committee', 'class' => 'form-select']
    )->label('Committee') ?>

    <!-- User -->
    <?= $form->field($model, 'user_id')->dropDownList(
        $users,
        ['prompt' => 'Select User', 'class' => 'form-select']
    )->label('User') ?>

    <!-- Role -->
    <!-- < ?= $form->field($model, 'role')->dropDownList(
        $roles,
        ['prompt' => 'Select Role', 'class' => 'form-select']
    )->label('Role') ?> -->

    <!-- Buttons -->
    <div class="form-group mt-4 d-flex gap-2">
        <?= Html::submitButton(
            $model->isNewRecord ? '<i class="fa fa-save"></i> Add Member' : '<i class="fa fa-save"></i> Update Member',
            ['class' => 'btn btn-primary px-4']
        ) ?>
        <?= Html::a('<i class="fa fa-times"></i> Cancel', ['boards/index'], ['class' => 'btn btn-outline-secondary px-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
