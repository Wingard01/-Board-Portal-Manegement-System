<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Send Notification - ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Send Notification';

?>
<div class="meetings-send-notification">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">
                <i class="fas fa-bell"></i> Send Custom Notification
            </h3>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                This will send a custom email notification to all meeting attendees.
            </div>

            <?php $form = ActiveForm::begin(); ?>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label"><strong>Meeting:</strong></label>
                    <p class="form-control-plaintext"><?= Html::encode($model->title) ?></p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <?= $form->field($model, 'subject')->textInput([
                        'name' => 'subject',
                        'value' => "Update: {$model->title}",
                        'maxlength' => true,
                        'class' => 'form-control'
                    ])->label('Subject') ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <?= $form->field($model, 'message')->textarea([
                        'name' => 'message',
                        'rows' => 8,
                        'class' => 'form-control',
                        'placeholder' => 'Enter your custom message here. This will be sent to all meeting attendees...'
                    ])->label('Message') ?>
                </div>
            </div>

            <div class="form-group">
                <?= Html::submitButton('<i class="fas fa-paper-plane"></i> Send Notification', [
                    'class' => 'btn btn-primary',
                    'data' => [
                        'confirm' => 'Are you sure you want to send this notification to all attendees?',
                        'method' => 'post',
                    ]
                ]) ?>
                
                <?= Html::a('<i class="fas fa-times"></i> Cancel', ['view', 'id' => $model->id], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <!-- Attendees List -->
            <div class="mt-4">
                <h5>Recipients:</h5>
                <div class="attendees-list">
                    <?php foreach ($model->participants as $participant): ?>
                        <?php if ($participant->user && $participant->user->email): ?>
                            <span class="badge bg-primary me-2 mb-2 p-2">
                                <i class="fas fa-user"></i> 
                                <?= Html::encode($participant->user->username) ?>
                                (<?= Html::encode($participant->user->email) ?>)
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>