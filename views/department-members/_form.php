<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Departments;
use app\models\Users;
use app\models\AuthItem;

/* @var $this yii\web\View */
/* @var $model app\models\DepartmentMembers */
/* @var $form yii\widgets\ActiveForm */
/* @var $departments array */
/* @var $users array */
/* @var $roles array */
?>

<div class="department-member-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'department_id')->dropDownList(
                ArrayHelper::map($departments, 'id', 'name'),
                ['prompt' => 'Select Department']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'user_id')->dropDownList(
                ArrayHelper::map($users, 'id', 'username'),
                ['prompt' => 'Select User']
            ) ?>
        </div>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'role')->dropDownList(
            ArrayHelper::map($roles, 'name', 'name'),
            ['prompt' => 'Select Role (optional)']
        ) ?>
    </div>

    <!-- Hidden company_id -->
    <?= $form->field($model, 'company_id')->hiddenInput()->label(false) ?>

    <div class="form-group d-flex gap-2">
        <?= Html::submitButton('Save Member', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['departments/all-departments'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
