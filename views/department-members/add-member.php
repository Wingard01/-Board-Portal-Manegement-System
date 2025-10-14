<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Departments;
use app\models\Users;
<<<<<<< HEAD
use app\models\Roles;
=======
>>>>>>> roles_permissions

/* @var $this yii\web\View */
/* @var $model app\models\DepartmentMembers */

$this->title = 'Add Department Member';

// Prepare dropdown data
$departments = ArrayHelper::map(Departments::find()->all(), 'id', 'name');
$users = ArrayHelper::map(Users::find()->all(), 'id', 'username');
<<<<<<< HEAD
$roles = ArrayHelper::map(Roles::find()->all(), 'id', 'name');
=======
>>>>>>> roles_permissions
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Fill in the details below to add a new member to a department</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'department_id')->dropDownList(
                            $departments,
                            ['prompt' => 'Select a Department', 'class' => 'form-select form-select-lg']
                        )->label('Department') ?>
                        <div class="form-text">
                            Choose the department this member will belong to
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'user_id')->dropDownList(
                            $users,
                            ['prompt' => 'Select a User', 'class' => 'form-select form-select-lg']
                        )->label('User') ?>
                        <div class="form-text">
                            Select the user you want to add to the department
                        </div>
                    </div>

                    <div class="mb-4">
<<<<<<< HEAD
                        <?= $form->field($model, 'role_id')->dropDownList(
=======
                        <?= $form->field($model, 'role')->dropDownList(
>>>>>>> roles_permissions
                            $roles,
                            ['prompt' => 'Select a Role (optional)', 'class' => 'form-select form-select-lg']
                        )->label('Role') ?>
                        <div class="form-text">
                            Assign a role to this member (optional)
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>
                        <?= Html::submitButton('Add Member', [
                            'class' => 'btn btn-primary btn-lg px-4'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>