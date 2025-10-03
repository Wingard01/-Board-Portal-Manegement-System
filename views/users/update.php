<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Roles;

$this->title = 'Update User: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Users List', 'url' => ['view']];
$this->params['breadcrumbs'][] = 'Update';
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

                    <div class="mb-4">
                        <?= $form->field($model, 'role_id')->dropDownList(
                            ArrayHelper::map(Roles::find()->all(), 'id', 'name'),
                            [
                                'prompt' => 'Select a Role',
                                'class' => 'form-select form-select-lg',
                            ]
                        )->label('User Role') ?>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', ['view'], [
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
