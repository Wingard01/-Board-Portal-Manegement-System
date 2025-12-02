<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = "Edit Participant: " . $model->user->username;
?>

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-warning text-dark py-3 px-4 rounded-top-3">
            <h3 class="mb-0 fw-bold">
                <i class="fas fa-user-edit me-2"></i><?= Html::encode($this->title) ?>
            </h3>
            <small class="opacity-75">
                Meeting: <?= Html::a($model->meeting->title, ['meetings/view', 'id' => $model->meeting_id]) ?>
            </small>
        </div>

        <div class="card-body p-4 p-md-5">
            <?php $form = ActiveForm::begin([
                'id' => 'meeting-participant-update-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-4'],
                    'labelOptions' => ['class' => 'form-label fw-semibold text-dark mb-2'],
                    'errorOptions' => ['class' => 'text-danger small mt-1'],
                ],
            ]); ?>

            <!-- User Info (Read-only) -->
            <div class="alert alert-light mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle me-3 fs-3 text-primary"></i>
                    <div>
                        <h6 class="mb-1">Participant Information</h6>
                        <div class="mb-1">
                            <strong>Name:</strong> <?= Html::encode($model->user->username) ?>
                        </div>
                        <?php if (property_exists($model->user, 'email') && $model->user->email): ?>
                            <div class="mb-1">
                                <strong>Email:</strong> <?= Html::encode($model->user->email) ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <strong>Company:</strong> <?= $model->meeting->company->name ?? 'Unknown' ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Editable Fields -->
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'role_name')->dropDownList(
                        yii\helpers\ArrayHelper::map(
                            Yii::$app->authManager->getRoles(),
                            'name',
                            'description'
                        ),
                        ['prompt' => '-- No Role --', 'class' => 'form-select shadow-sm']
                    ) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'rsvp_status')->dropDownList([
                        'tentative' => 'Tentative',
                        'accepted' => 'Accepted',
                        'declined' => 'Declined'
                    ], ['class' => 'form-select shadow-sm']) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'attendance_status')->dropDownList([
                        '' => 'Not Set',
                        'absent' => 'Absent',
                        'present' => 'Present'
                    ], ['class' => 'form-select shadow-sm']) ?>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-5 pt-3 border-top">
                <div class="d-flex justify-content-between">
                    <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Back to Participants', 
                        ['index', 'meeting_id' => $model->meeting_id], 
                        ['class' => 'btn btn-outline-secondary']
                    ) ?>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fas fa-trash me-2"></i>Delete', 
                            ['delete', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-outline-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to remove this participant?',
                                    'method' => 'post',
                                ]
                            ]
                        ) ?>
                        <?= Html::submitButton('<i class="fas fa-save me-2"></i>Save Changes', [
                            'class' => 'btn btn-primary px-4'
                        ]) ?>
                    </div>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>