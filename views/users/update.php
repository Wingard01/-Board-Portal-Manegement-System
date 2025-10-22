<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\models\Company;

$this->title = 'Update User: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Users List', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';

// Fetch all roles from authManager
$auth = Yii::$app->authManager;
$allRoles = $auth->getRoles();
if (!Yii::$app->user->can('superAdmin')) {
    foreach ($allRoles as $key => $role) {
        if ($role->name === 'superAdmin' || (isset($role->level) && $role->level === 'group')) {
            unset($allRoles[$key]);
        }
    }
}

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
                        <?= $form->field($model, 'phone_number')->textInput([
                            'placeholder' => 'Enter phone number',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'residence')->textInput([
                            'placeholder' => 'Enter place of residence',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'home_district')->textInput([
                            'placeholder' => 'Enter home district',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'nin')->textInput([
                            'placeholder' => 'Enter NIN (National ID Number)',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <h5 class="mt-4 mb-2 text-primary fw-bold">Next of Kin Details</h5></br>

                    <div class="mb-4">
                        <?= $form->field($model, 'next_of_kin_name')->textInput([
                            'placeholder' => 'Enter next of kin name',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'next_of_kin_phone')->textInput([
                            'placeholder' => 'Enter next of kin phone number',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>


                    <div class="mb-4">
                        <?= $form->field($model, 'password')->passwordInput([
                            'placeholder' => 'Leave blank to keep current password',
                            'class' => 'form-control form-control-lg',
                        ])->label('Password') ?>
                    </div>

            
                   <!-- ✅ Role and Company Fields -->
                   <?php if (Yii::$app->user->can('superadmin')): ?>
                        <div class = "mb-4">
                        <?= $form->field($model, 'role_name')->dropDownList(
                            ArrayHelper::map($roles, 'name', 'name'),
                            [
                                'prompt' => 'Select Role',
                                'class' => 'form-select form-select-lg',
                                'id' => 'roleSelect'
                            ]
                        )->label('Role') ?>

                        <!-- Company dropdown (hidden for GroupCEO) -->
                        <div id="companyField">
                            <?= $form->field($model, 'company_id')->dropDownList(
                                ArrayHelper::map(\app\models\Company::find()->all(), 'id', 'name'),
                                ['prompt' => 'Select Company', 'class' => 'form-select form-select-lg']
                            )->label('Company') ?>
                        </div>

                        <?php
                        $this->registerJs("
        $('#roleSelect').on('change', function() {
            if ($(this).val() === 'GroupCEO') {
                $('#companyField').hide();
            } else {
                $('#companyField').show();
            }
        }).trigger('change');
    ");
                        ?>
                        </div>
                        <?php endif; ?>

                    <!-- < ?php else: ?> -->
                    <!-- ✅ RBAC Roles Dropdown -->
                    <!-- <div class="mb-4">
                        < ?= $form->field($model, 'role')->dropDownList(
                            $roleOptions,
                            [
                                'prompt' => 'Select a Role',
                                'class' => 'form-select form-select-lg',
                                'options' => [$currentRole => ['Selected' => true]],
                            ]
                        )->label('User Role') ?>
                    </div> -->

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['users/view'], [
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