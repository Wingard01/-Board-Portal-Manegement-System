<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Users */

$this->title = 'Change Password';
$this->params['breadcrumbs'][] = ['label' => 'My Profile', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="mdi mdi-lock-reset me-2"></i>Change Password</h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <?= $form->field($model, 'current_password')->passwordInput([
                        'placeholder' => 'Enter current password',
                        'class' => 'form-control',
                    ]) ?>

                    <?= $form->field($model, 'new_password')->passwordInput([
                        'placeholder' => 'Enter new password',
                        'class' => 'form-control',
                    ]) ?>

                    <?= $form->field($model, 'confirm_password')->passwordInput([
                        'placeholder' => 'Confirm new password',
                        'class' => 'form-control',
                    ]) ?>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('<i class="mdi mdi-lock-reset me-2"></i>Change Password', 
                            ['class' => 'btn btn-primary']
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>