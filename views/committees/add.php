<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $model->isNewRecord ? 'Add Committee' : 'Edit Committee';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
    <?= $form->field($model, 'company_id')->dropDownList($companies, ['prompt' => 'Select Company']) ?>
    <?= $form->field($model, 'department_id')->dropDownList($departments, ['prompt' => 'Select Department']) ?>
    <?= $form->field($model, 'status')->dropDownList(['Active'=>'Active','Inactive'=>'Inactive'], ['prompt'=>'Select Status']) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Save' : 'Update', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['committees/index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
