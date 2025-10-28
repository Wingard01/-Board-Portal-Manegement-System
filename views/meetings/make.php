<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var $model \app\models\Meetings */
/** @var $participants \app\models\MeetingParticipants[] */
/** @var $users \app\models\Users[] */
?>

<div class="meetings-form">
    <?php $form = ActiveForm::begin(); ?>
    
    <!-- Meeting Details -->
    <div class="card">
        <div class="card-header">
            <h5>Meeting Details</h5>
        </div>
        <div class="card-body">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
            <?= $form->field($model, 'start_time')->textInput(['type' => 'datetime-local']) ?>
            <?= $form->field($model, 'end_time')->textInput(['type' => 'datetime-local']) ?>
            <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    
    <!-- Participants Section -->
    <?= $this->render('_participants_form', [
        'form' => $form,
        'model' => $model,
        'participants' => $participants,
        'users' => $users,
    ]) ?>
    
    <div class="form-group mt-3">
        <?= Html::submitButton('<i class="bi bi-check-circle"></i> Save Meeting', ['class' => 'btn btn-success btn-lg']) ?>
        <?= Html::a('<i class="bi bi-x-circle"></i> Cancel', ['index'], ['class' => 'btn btn-secondary btn-lg']) ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>