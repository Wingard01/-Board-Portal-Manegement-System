<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Users;
use app\models\Departments;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */
/* @var $form yii\widgets\ActiveForm */

$companyId = Yii::$app->session->get('company_id'); // current company ID

// Fetch active users for this company only
$usersList = ArrayHelper::map(
    Users::find()
        ->where(['status' => 'active', 'company_id' => $companyId])
        ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])
        ->all(),
    'id',
    function($user) {
        return trim($user->first_name . ' ' . $user->last_name) ?: $user->username;
    }
);

// Fetch departments for this company only
$departmentsList = ArrayHelper::map(
    Departments::find()
        ->where(['company_id' => $companyId])
        ->orderBy(['name' => SORT_ASC])
        ->all(),
    'id',
    'name'
);
?>

<div class="executive-management-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'user_id')->dropDownList(
                $usersList,
                ['prompt' => 'Select Executive', 'class' => 'form-control']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'role')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'department_id')->dropDownList(
                $departmentsList,
                ['prompt' => 'Select Department', 'class' => 'form-control']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'start_date')->input('date') ?>
        </div>
    </div>

    <div class="form-group d-flex">
        <?= Html::submitButton($model->isNewRecord ? '<i class="fa fa-plus"></i> Create' : '<i class="fa fa-edit"></i> Update', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
