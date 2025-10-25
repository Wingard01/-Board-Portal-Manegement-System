<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Users */

$this->title = 'My Profile';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <div class="profile-picture-wrapper mb-3">
                        <img src="<?= $model->getProfilePictureUrl() ?>" 
                             alt="Profile Picture" 
                             class="rounded-circle img-fluid"
                             style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #f8f9fa;">
                    </div>
                    <h4 class="fw-bold text-primary"><?= Html::encode($model->getFullName()) ?></h4>
                    <p class="text-muted mb-2"><?= Html::encode($model->username) ?></p>
                    <p class="text-muted mb-3"><?= Html::encode($model->email) ?></p>
                    
                    <?php if ($model->company): ?>
                        <div class="mb-3">
                            <span class="badge bg-primary"><?= Html::encode($model->company->name) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2">
                        <?= Html::a('<i class="mdi mdi-lock-reset me-2"></i>Change Password', 
                            ['change-password'], 
                            ['class' => 'btn btn-outline-primary btn-sm']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="mdi mdi-account-edit me-2"></i>Edit Profile</h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'options' => ['enctype' => 'multipart/form-data'],
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'first_name')->textInput([
                                'placeholder' => 'Enter first name',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'last_name')->textInput([
                                'placeholder' => 'Enter last name',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'username')->textInput([
                                'placeholder' => 'Enter username',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'email')->textInput([
                                'type' => 'email',
                                'placeholder' => 'Enter email address',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>

                    <?= $form->field($model, 'phone')->textInput([
                        'placeholder' => 'Enter phone number',
                        'class' => 'form-control',
                    ]) ?>

                    <?= $form->field($model, 'bio')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Tell us about yourself...',
                        'class' => 'form-control',
                    ]) ?>

                    <!-- Profile Picture Upload -->
                    <div class="mb-4">
                        <?= $form->field($model, 'profile_picture')->fileInput([
                            'class' => 'form-control',
                            'accept' => 'image/*'
                        ]) ?>
                        <div class="form-text">
                            <small class="text-muted">Recommended size: 150x150 pixels. Max file size: 2MB.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', ['/site/dashboard'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('<i class="mdi mdi-content-save me-2"></i>Update Profile', 
                            ['class' => 'btn btn-primary']
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-picture-wrapper {
    position: relative;
    display: inline-block;
}

.profile-picture-wrapper:hover::after {
    content: 'Change Photo';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    cursor: pointer;
}
</style>