<?php
<<<<<<< HEAD
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Departments;
use app\models\Users;
use app\models\Roles;

/* @var $this yii\web\View */
/* @var $model app\models\DepartmentMembers */
=======
use app\models\Departments;
use app\models\Users;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\AuthItem;

/* @var $roles array */
$roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();

>>>>>>> roles_permissions

$this->title = 'Update Department Member: ' . ($model->user ? $model->user->username : '');
$this->params['breadcrumbs'][] = ['label' => 'Department Members List', 'url' => ['all-members']];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Edit the details below to update the department member</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'department_id')->dropDownList(
                            ArrayHelper::map(Departments::find()->all(), 'id', 'name'),
                            ['prompt' => 'Select Department', 'class' => 'form-select form-select-lg']
                        )->label('Department') ?>
                        <div class="form-text">
                            Assign the member to a department
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'user_id')->dropDownList(
                            ArrayHelper::map(Users::find()->all(), 'id', 'username'),
                            ['prompt' => 'Select User', 'class' => 'form-select form-select-lg']
                        )->label('User') ?>
                        <div class="form-text">
                            Select the user for this membership
                        </div>
                    </div>

                    <div class="mb-4">
<<<<<<< HEAD
                        <?= $form->field($model, 'role_id')->dropDownList(
                            ArrayHelper::map(Roles::find()->all(), 'id', 'name'),
                            ['prompt' => 'Select Role (optional)', 'class' => 'form-select form-select-lg']
                        )->label('Role') ?>
                        <div class="form-text">
                        Assign a role to this member (optional)
=======
                        <?= $form->field($model, 'role')->dropDownList(
                            ArrayHelper::map(AuthItem::find()->where(['type' => 1])->all(), 'name', 'name'),
                            ['prompt' => 'Select Role (optional)', 'class' => 'form-select form-select-lg']
                        )->label('Role')
                            ?>
                        <div class="form-text">
                            Assign a role to this member (optional)
>>>>>>> roles_permissions
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['all-members'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>
                        <?= Html::submitButton(
                            '<i class="bi bi-pencil-square me-2 text-white"></i> Update Member',
                            ['class' => 'btn btn-primary btn-lg px-4', 'encode' => false]
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
<<<<<<< HEAD
</div>
=======
</div>
>>>>>>> roles_permissions
