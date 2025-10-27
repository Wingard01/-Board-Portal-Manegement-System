<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Board Member';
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
.form-control:not(textarea), .form-select {
    height: 32px !important;
    padding: 4px 8px !important;
    font-size: 0.9rem;
}
textarea.form-control { min-height: 100px !important; }
::placeholder { color: #6c757d !important; opacity: 1 !important; }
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

                <?= $form->field($model, 'board_id')->dropDownList($boards, ['prompt' => 'Select Board', 'class' => 'form-select']) ?>
                <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Select User', 'class' => 'form-select']) ?>
                <?= $form->field($model, 'role')->dropDownList($roles, ['prompt' => 'Select Role', 'class' => 'form-select']) ?>

                <div class="mt-3 d-flex gap-2">
                    <?= Html::submitButton('<i class="fa fa-save"></i> Save', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('<i class="fa fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            <?php else: ?>
                <div class="alert alert-danger">You do not have permission to add board members.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
