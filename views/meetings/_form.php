<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Meetings */
/* @var $form yii\widgets\ActiveForm */
/* @var $committees array */
/* @var $departments array */

$this->registerJs("
    $('#meetings-meeting_type').on('change', function() {
        var meetingType = $(this).val();
        
        // Hide all conditional fields
        $('.committee-field, .department-field, .virtual-meeting-fields').hide();
        $('#meetings-committee_id, #meetings-department_id').prop('required', false);
        $('#meetings-committee_id, #meetings-department_id').val('');
        
        // Show relevant fields based on meeting type
        if (meetingType === 'committee') {
            $('.committee-field').show();
            $('#meetings-committee_id').prop('required', true);
        } else if (meetingType === 'department') {
            $('.department-field').show();
            $('#meetings-department_id').prop('required', true);
        }
        
        // Show virtual meeting fields for all types
        if (meetingType) {
            $('.virtual-meeting-fields').show();
        }
    });
    
    $('#meetings-meeting_platform').on('change', function() {
        var platform = $(this).val();
        if (platform && platform !== '') {
            $('.virtual-link-field').show();
        } else {
            $('.virtual-link-field').hide();
            $('#meetings-virtual_meeting_link').val('');
        }
    });
    
    // Trigger on page load
    $('#meetings-meeting_type').trigger('change');
    $('#meetings-meeting_platform').trigger('change');
");
?>

<div class="meeting-form">
    <?php $form = ActiveForm::begin([
        'id' => 'meeting-form',
        'options' => ['data-pjax' => true],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'options' => ['class' => 'mb-2'],
            'labelOptions' => ['class' => 'form-label'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <!-- Basic Information -->
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'title')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'Enter meeting title'
            ])->label('Meeting Title <span class="text-danger">*</span>') ?>
        </div>
        
        <div class="col-md-6">
            <?= $form->field($model, 'meeting_type')->dropDownList([
                'board' => 'Board Meeting',
                'executive' => 'Executive Meeting',
                'shareholder' => 'Shareholder Meeting',
                'general' => 'General Meeting',
                'committee' => 'Committee Meeting',
                'department' => 'Department Meeting',
            ], [
                'prompt' => 'Select Meeting Type',
                'class' => 'form-select',
            ])->label('Meeting Type') ?>
        </div>
    </div>

    <!-- Conditional: Committee Field -->
    <div class="row committee-field" style="display:none;">
        <div class="col-md-12">
            <?= $form->field($model, 'committee_id')->dropDownList($committees, [
                'prompt' => 'Select Committee',
                'class' => 'form-select',
            ])->label('Committee <span class="text-danger">*</span>') ?>
        </div>
    </div>

    <!-- Conditional: Department Field -->
    <div class="row department-field" style="display:none;">
        <div class="col-md-12">
            <?= $form->field($model, 'department_id')->dropDownList($departments, [
                'prompt' => 'Select Department',
                'class' => 'form-select',
            ])->label('Department <span class="text-danger">*</span>') ?>
        </div>
    </div>

    <!-- Description -->
    <?= $form->field($model, 'description')->textarea([
        'rows' => 3,
        'class' => 'form-control',
        'placeholder' => 'Describe the meeting purpose'
    ])->label('Description') ?>

    <!-- Date and Time -->
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'start_time')->input('datetime-local', [
                'class' => 'form-control'
            ])->label('Start Time <span class="text-danger">*</span>') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'end_time')->input('datetime-local', [
                'class' => 'form-control'
            ])->label('End Time <span class="text-danger">*</span>') ?>
        </div>
    </div>

    <!-- Location and Recurring -->
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'location')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'e.g., Conference Room A'
            ])->label('Physical Location') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'recurring')->dropDownList([
                'none' => 'None',
                'daily' => 'Daily',
                'weekly' => 'Weekly',
                'monthly' => 'Monthly',
                'yearly' => 'Yearly'
            ], [
                'class' => 'form-select',
            ])->label('Recurring Pattern') ?>
        </div>
    </div>

    <!-- Virtual Meeting Section -->
    <div class="virtual-meeting-fields" style="display:none;">
        <h6 class="section-header">
            <i class="fa fa-video"></i>Virtual Meeting Details
        </h6>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'meeting_platform')->dropDownList([
                    '' => 'None - Physical Only',
                    'zoom' => 'Zoom',
                    'teams' => 'Microsoft Teams',
                    'meet' => 'Google Meet',
                    'webex' => 'Cisco Webex',
                    'other' => 'Other Platform'
                ], [
                    'class' => 'form-select',
                ])->label('Meeting Platform') ?>
            </div>
            <div class="col-md-6 virtual-link-field" style="display:none;">
                <?= $form->field($model, 'virtual_meeting_link')->textInput([
                    'class' => 'form-control',
                    'placeholder' => 'https://zoom.us/j/123456789'
                ])->label('Virtual Meeting Link') ?>
            </div>
        </div>
    </div>

    <!-- Info Alert -->
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info mb-3">
                <i class="fa fa-info-circle"></i>
                <strong>Note:</strong> Meeting number will be auto-generated based on meeting type and date.
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-group d-flex mt-3">
        <?= Html::submitButton('<i class="fa fa-save"></i> Create Meeting', [
            'class' => 'btn btn-primary'
        ]) ?>
        <?= Html::a('<i class="fa fa-times"></i> Cancel', ['index'], [
            'class' => 'btn btn-outline-secondary'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div> 