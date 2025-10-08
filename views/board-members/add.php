<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $model->isNewRecord ? 'Add Member' : 'Edit Member';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'board_id')->dropDownList($boards, ['prompt' => 'Select Board']) ?>
    <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Select User']) ?>
    <!-- < ?= $form->field($model, 'role_id')->dropDownList($roles, ['prompt' => 'Select Role']) ?> -->

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Save' : 'Update', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['board-members/index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
