<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\CommitteeMembers */
/* @var $committees array */
/* @var $users array */
/* @var $committee_id int */
?>

<div class="committee-members-form">

    <?php $form = ActiveForm::begin([
        'id' => 'committee-member-form',
        'options' => ['data-pjax' => true],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'options' => ['class' => 'mb-3'],
            'labelOptions' => ['class' => 'form-label'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <!-- Committee and User in one row -->
    <div class="row">
        <!-- Committee dropdown - left column -->
        <div class="col-md-6">
            <?= $form->field($model, 'committee_id')->dropDownList(
                $committees,
                [
                    'prompt' => 'Select Committee', 
                    'class' => 'form-select',
                    'id' => 'committee-select',
                    'options' => $committee_id ? [$committee_id => ['selected' => true]] : []
                ]
            )->label('Committee') ?>
        </div>
        
        <!-- User multi-select - right column -->
        <div class="col-md-6">
            <div class="form-group field-committeemembers-user_id mb-3">
                <label class="form-label" for="user-multi-select">Select Users (Multiple)</label>
                <select name="CommitteeMembers[user_id][]" id="user-multi-select" 
                        class="form-control" multiple size="8">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $id => $username): ?>
                            <option value="<?= Html::encode($id) ?>">
                                <?= Html::encode($username) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Select a committee first</option>
                    <?php endif; ?>
                </select>
                <div class="small text-muted mt-1">
                    <i class="fa fa-info-circle"></i> Hold Ctrl (or Cmd on Mac) to select multiple users
                </div>
                <div class="help-block"></div>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="form-group mt-4 d-flex gap-2">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Add Member(s)' : 'Update Member',
            ['class' => 'btn btn-outline-primary px-4',  'style' => 'width:140px;', 'id' => 'submit-btn']
        ) ?>
        <?= Html::a('<i class="fa fa-times"></i> Cancel', ['committees/index', 'board_id' => $board_id], ['class' => 'btn btn-outline-secondary px-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
// Add JavaScript for dynamic user loading based on committee selection
$url = Yii::$app->urlManager->createUrl(['committee-members/get-users-by-committee']);
$js = <<<JS
$(document).ready(function() {
    // Function to load users for selected committee
    function loadUsersForCommittee(committeeId) {
        if (!committeeId) {
            $('#user-multi-select').html('<option value="">Select a committee first</option>');
            return;
        }
        
        $.ajax({
            url: '$url',
            type: 'GET',
            data: {committee_id: committeeId},
            success: function(response) {
                $('#user-multi-select').html(response);
            },
            error: function() {
                $('#user-multi-select').html('<option value="">Error loading users</option>');
            }
        });
    }
    
    // Load users when committee selection changes
    $('#committee-select').on('change', function() {
        var committeeId = $(this).val();
        loadUsersForCommittee(committeeId);
    });
    
    // Load users for pre-selected committee (if any)
    var initialCommitteeId = $('#committee-select').val();
    if (initialCommitteeId) {
        loadUsersForCommittee(initialCommitteeId);
    }
    
    // Validation for multi-select
    $('#committee-member-form').on('submit', function(e) {
        var selectedUsers = $('#user-multi-select').val();
        if (!selectedUsers || selectedUsers.length === 0) {
            e.preventDefault();
            alert('Please select at least one user.');
            $('#user-multi-select').focus();
            return false;
        }
        
        // Also validate committee
        var committee = $('#committee-select').val();
        if (!committee) {
            e.preventDefault();
            alert('Please select a committee.');
            $('#committee-select').focus();
            return false;
        }
    });
});
JS;

$this->registerJs($js);
?>