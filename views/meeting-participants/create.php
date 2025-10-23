<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $model app\models\MeetingParticipants */
/* @var $users app\models\Users[] */
/* @var $meeting app\models\Meetings */

$this->title = "Add Participant to " . $meeting->title;
?>

<h3><?= Html::encode($this->title) ?></h3>

<div class="meeting-participant-form">

    <?php $form = ActiveForm::begin(); ?>

    <!-- Select User -->
    <?= $form->field($model, 'user_id')->dropDownList(
        yii\helpers\ArrayHelper::map($users, 'id', 'username'),
        ['prompt' => 'Select User']
    ) ?>

    <!-- Select Role (using RBAC roles) -->
    <?= $form->field($model, 'role_name')->dropDownList(
        yii\helpers\ArrayHelper::map(
            Yii::$app->authManager->getRoles(), // fetch all RBAC roles
            'name', // key stored in DB
            'description' // value displayed in dropdown
        ),
        ['prompt' => 'Select Role (optional)']
    ) ?>

    <!-- RSVP Status -->
    <?= $form->field($model, 'rsvp_status')->dropDownList([
        'tentative' => 'Tentative',
        'accepted' => 'Accepted',
        'declined' => 'Declined'
    ], ['prompt' => 'Select RSVP Status']) ?>

    <!-- Attendance Status -->
    <?= $form->field($model, 'attendance_status')->dropDownList([
        'absent' => 'Absent',
        'present' => 'Present'
    ], ['prompt' => 'Select Attendance Status']) ?>

    <!-- Buttons -->
    <div class="form-group">
        <?= Html::submitButton('Add Participant', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index', 'meeting_id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
