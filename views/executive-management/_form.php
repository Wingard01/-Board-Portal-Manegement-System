<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Users;
use app\models\Departments;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */
/* @var $form yii\widgets\ActiveForm */

// Fetch active users for the dropdown (optional: filter by company if needed)
$usersList = ArrayHelper::map(
    Users::find()->where(['status' => 'active'])->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])->all(),
    'id',
    function($user) {
        return trim($user->first_name . ' ' . $user->last_name) ?: $user->username;
    }
);

// Fetch departments for dropdown
$departmentsList = ArrayHelper::map(
    Departments::find()->orderBy(['name' => SORT_ASC])->all(),
    'id',
    'name'
);
?>

<div class="executive-management-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->dropDownList(
        $usersList,
        [
            'prompt' => 'Select Executive',
            'class' => 'form-control',
            'style' => 'min-width:200px;' // optional for better visibility
        ]
    ) ?>

    <?= $form->field($model, 'role')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'department_id')->dropDownList(
        $departmentsList,
        ['prompt' => 'Select Department', 'class' => 'form-control']
    ) ?>

    <?= $form->field($model, 'start_date')->input('date') ?>
    <?= $form->field($model, 'end_date')->input('date') ?>

    <?= $form->field($model, 'is_active')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? '<i class="fa fa-plus"></i> Create' : '<i class="fa fa-edit"></i> Update', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
