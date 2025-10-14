<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Update User: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Users List', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';

// Fetch all roles from authManager
$auth = Yii::$app->authManager;
$allRoles = $auth->getRoles();
$roleOptions = [];
foreach ($allRoles as $role) {
    $roleOptions[$role->name] = ucfirst($role->name);
}

// Get user’s currently assigned role
$userRoles = $auth->getRolesByUser($model->id);
$currentRole = !empty($userRoles) ? array_keys($userRoles)[0] : null;
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Edit the details below to update the user</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'username')->textInput([
                            'placeholder' => 'Enter username',
                            'class' => 'form-control form-control-lg',
                        ])->label('Username') ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'email')->textInput([
                            'placeholder' => 'Enter email address',
                            'class' => 'form-control form-control-lg',
                        ])->label('Email') ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'password')->passwordInput([
                            'placeholder' => 'Leave blank to keep current password',
                            'class' => 'form-control form-control-lg',
                        ])->label('Password') ?>
                    </div>

                    <!-- ✅ RBAC Roles Dropdown -->
                    <div class="mb-4">
                        <?= $form->field($model, 'role')->dropDownList(
                            $roleOptions,
                            [
                                'prompt' => 'Select a Role',
                                'class' => 'form-select form-select-lg',
                                'options' => [$currentRole => ['Selected' => true]],
                            ]
                        )->label('User Role') ?>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['view'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>

                        <?= Html::submitButton('Update User', [
                            'class' => 'btn btn-primary btn-lg px-4'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>