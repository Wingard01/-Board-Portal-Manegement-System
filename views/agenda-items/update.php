<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaItems */
/* @var $meetings app\models\Meetings[] */
/* @var $users app\models\Users[] */

$this->title = 'Update Agenda Item: ' . Html::encode($model->title);
?>

<!-- Inline CSS for double line and compact inputs -->
<style>
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }
    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    /* Make all form labels bold */
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10,12,14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i { font-size: 1.1rem; color: rgb(10,12,14); }
    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }
    .icon-circle i { font-size: 10px; color: #000; }
    .form-control:not(textarea),
    .form-select { height: 32px !important; padding: 4px 8px !important; font-size: 0.9rem; }
    textarea.form-control { min-height: 100px !important; }
    .form-group.d-flex { gap: 8px; justify-content: flex-start; }
    .form-group.d-flex .btn { width: 140px; text-align: center; }
    ::placeholder { color: #6c757d !important; opacity: 1 !important; }
    ::-webkit-input-placeholder { color: #6c757d !important; }
    :-ms-input-placeholder { color: #6c757d !important; }
    ::-ms-input-placeholder { color: #6c757d !important; }
    
    /* Additional styles */
    .field-hint {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
        font-style: italic;
    }
    
    .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 10px;
    }
    
    .btn-submit {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    /* Meeting info box */
    .meeting-info {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .meeting-info label {
        font-weight: 600;
        color: #495057;
        display: block;
        margin-bottom: 4px;
    }
    
    .meeting-info .value {
        color: #6c757d;
    }
    
    /* Additional styles for update form */
    .agenda-items-update {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .agenda-items-form-container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
    }
    
    .form-body {
        padding: 30px;
    }
    
    .form-info {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #dee2e6;
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .form-info i {
        margin-right: 5px;
    }
    
    /* Action items checkbox styling */
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .form-check-input:checked {
        background-color: #1a73e8;
        border-color: #1a73e8;
    }
    
    .form-check-label {
        font-weight: normal;
        cursor: pointer;
    }
    
    .form-check {
        padding-left: 1.5rem;
    }
    
    .form-check-input {
        margin-left: -1.5rem;
        margin-top: 0.3rem;
    }
    
    .alert-info {
        background-color: #e7f3fe;
        border-color: #b8daff;
        color: #004085;
        padding: 0.75rem 1.25rem;
        border-radius: 0.25rem;
        font-size: 0.9rem;
    }
</style>

<div class="agenda-items-update">
    <div class="agenda-items-form-container">
        <div class="form-body">
            <!-- Title with plus icon -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-edit"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information -->
            <div class="meeting-info mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <label>Meeting Title</label>
                        <div class="value">
                            <?= $model->meeting ? Html::encode($model->meeting->title) : 'Meeting not found' ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Meeting Time</label>
                        <div class="value">
                            <?php if ($model->meeting && $model->meeting->start_time): ?>
                                <?= Yii::$app->formatter->asDate($model->meeting->start_time) . ' ' . Yii::$app->formatter->asTime($model->meeting->start_time, 'short') ?>
                                <?= $model->meeting->end_time ? ' - ' . Yii::$app->formatter->asTime($model->meeting->end_time, 'short') : '' ?>
                            <?php else: ?>
                                Not set
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'agenda-items-form'],
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'form-group mb-3']
                ]
            ]); ?>

            <!-- Meeting Selection Dropdown -->
            <div class="form-group">
                <?= $form->field($model, 'meeting_id')
                    ->dropDownList(
                        ArrayHelper::map($meetings, 'id', 'title'),
                        [
                            'prompt' => 'Select Meeting',
                            'class' => 'form-control form-select'
                        ]
                    )->label('Meeting') ?>
            </div>

            <!-- Two Column Layout -->
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <!-- Title -->
                    <div class="form-group">
                        <?= $form->field($model, 'title')
                            ->textInput([
                                'maxlength' => true,
                                'placeholder' => 'Enter agenda item title...'
                            ])
                            ->label('Title') ?>
                    </div>

                    <!-- Priority -->
                    <div class="form-group">
                        <?= $form->field($model, 'priority')
                            ->dropDownList([
                                1 => 'Low Priority',
                                2 => 'Medium Priority',
                                3 => 'High Priority',
                            ], [
                                'prompt' => 'Select Priority Level',
                                'class' => 'form-control form-select'
                            ])->label('Priority') ?>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <!-- Status -->
                    <div class="form-group">
                        <?= $form->field($model, 'status')
                            ->dropDownList([
                                'pending' => 'Pending',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                                'deferred' => 'Deferred',
                                'cancelled' => 'Cancelled'
                            ], ['class' => 'form-control form-select'])->label('Status') ?>
                    </div>

                    <!-- Time Allocation (Optional) -->
                    <div class="form-group">
                        <label>Estimated Duration (optional)</label>
                        <div class="input-group">
                            <input type="number" 
                                   class="form-control" 
                                   placeholder="Minutes" 
                                   min="1" 
                                   max="240"
                                   name="estimated_duration"
                                   value="<?= isset($model->estimated_duration) ? $model->estimated_duration : '' ?>">
                            <span class="input-group-text">minutes</span>
                        </div>
                        <div class="field-hint">Optional: Estimated time needed for this agenda item</div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group">
                <?= $form->field($model, 'description')
                    ->textarea([
                        'rows' => 5,
                        'placeholder' => 'Enter detailed description of the agenda item. Include any background information, objectives, and expected outcomes...',
                        'class' => 'form-control'
                    ])
                    ->label('Description') ?>
                <div class="field-hint">Be specific about what needs to be discussed, any decisions required, and expected outcomes.</div>
            </div>

            <!-- Additional Information -->
            <div class="form-group">
                <label>Additional Information (Optional)</label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Presenter / Owner</label>
                            <input type="text" 
                                   class="form-control" 
                                   placeholder="Name of person presenting this item"
                                   name="presenter"
                                   value="<?= isset($model->presenter) ? $model->presenter : '' ?>">
                        </div>
                    </div>
                   <!--  <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Supporting Documents</label>
                            <input type="file" class="form-control" id="supportingDocs" name="supportingDocs[]" multiple>
                            <div class="field-hint">Upload any supporting documents (PDF, Word, Excel)</div>
                            
                            <?php if (isset($model->attachments) && !empty($model->attachments)): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Current documents:</small>
                                    <ul class="list-unstyled mb-0">
                                        <?php foreach ($model->attachments as $attachment): ?>
                                            <li>
                                                <small>
                                                    <i class="fas fa-file-pdf text-danger"></i>
                                                    <?= Html::encode($attachment->filename) ?>
                                                    <?= Html::a('<i class="fas fa-trash-alt text-danger"></i>', 
                                                        ['delete-attachment', 'id' => $model->id, 'attachmentId' => $attachment->id], 
                                                        [
                                                            'class' => 'ml-2',
                                                            'title' => 'Delete document',
                                                            'data-confirm' => 'Are you sure you want to delete this document?'
                                                        ]
                                                    ) ?>
                                                </small>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div> -->
                </div>
            </div>

            <!-- Link Existing Action Items -->
            <div class="form-group">
                <label>Link Existing Action Items (Optional)</label>
                <div class="bg-light p-3 rounded border">
                    <small class="text-muted d-block mb-2">Select action items from this meeting to link to this agenda item:</small>
                    <div class="row">
                        <?php 
                        // Get all action items for this meeting
                        $actionItems = \app\models\ActionItems::find()
                            ->where(['meeting_id' => $model->meeting_id])
                            ->orderBy(['created_at' => SORT_DESC])
                            ->all();
                        
                        // Get action items already linked to this agenda item
                        $linkedActionItemIds = ArrayHelper::getColumn($model->actionItems, 'id');
                        ?>
                        
                        <?php if (!empty($actionItems)): ?>
                            <?php foreach ($actionItems as $actionItem): ?>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           class="form-check-input" 
                                           name="linked_action_items[]" 
                                           value="<?= $actionItem->id ?>"
                                           id="action_item_<?= $actionItem->id ?>"
                                           <?= in_array($actionItem->id, $linkedActionItemIds) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="action_item_<?= $actionItem->id ?>">
                                        <small>
                                            <strong><?= Html::encode(substr($actionItem->description, 0, 50)) ?>...</strong><br>
                                            <span class="text-muted">
                                                Status: <?= ucfirst($actionItem->status) ?>,
                                                Due: <?= $actionItem->due_date ? date('Y-m-d', strtotime($actionItem->due_date)) : 'No due date' ?>
                                            </span>
                                        </small>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i> No action items have been created for this meeting yet.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="field-hint mt-2">
                        Check the boxes to link existing action items to this agenda item. Uncheck to unlink.
                    </div>
                </div>
            </div>

            <!-- Updated By (hidden field) -->
            <?= $form->field($model, 'updated_by')->hiddenInput(['value' => Yii::$app->user->id])->label(false) ?>

            <!-- Form Actions -->
            <div class="form-actions">
                <?= Html::a(
                    '<i class="fa fa-times"></i> Cancel',
                    ['view', 'id' => $model->id],
                    ['class' => 'btn btn-cancel']
                ) ?>
                
                <?= Html::a(
                    '<i class="fa fa-eye"></i> View',
                    ['view', 'id' => $model->id],
                    ['class' => 'btn btn-outline-info btn-cancel']
                ) ?>
                
                <?= Html::submitButton(
                    '<i class="fa fa-save"></i> Update Agenda Item',
                    ['class' => 'btn btn-submit']
                ) ?>
            </div>

            <!-- Form Info -->
            <div class="form-info">
                <p class="mb-0">
                    <i class="fa fa-info-circle"></i>
                    Created: <?= $model->created_at ? date('F j, Y, g:i a', strtotime($model->created_at)) : 'N/A' ?>
                    <?php if ($model->updated_at && $model->updated_at != $model->created_at): ?>
                        | Last updated: <?= date('F j, Y, g:i a', strtotime($model->updated_at)) ?>
                    <?php endif; ?>
                    <?php if (isset($model->createdBy) && $model->createdBy): ?>
                        | Created by: <?= Html::encode($model->createdBy->username) ?>
                    <?php endif; ?>
                </p>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// JavaScript for enhanced form functionality
$js = <<<JS
$(document).ready(function() {
    // File upload preview
    $('#supportingDocs').on('change', function() {
        const files = this.files;
        if (files.length > 0) {
            let fileList = $('<div class="mt-2"><small class="text-muted">Selected files:</small><ul class="list-unstyled mb-0"></ul></div>');
            const list = fileList.find('ul');
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const listItem = $('<li><small><i class="fas fa-file text-primary mr-1"></i>' + 
                                 file.name + ' (' + (file.size / 1024).toFixed(2) + ' KB)</small></li>');
                list.append(listItem);
            }
            
            $(this).next('.field-hint').before(fileList);
        }
    });
    
    // Form validation
    $('form').on('submit', function() {
        const title = $('#agendaitems-title').val().trim();
        const meetingId = $('#agendaitems-meeting_id').val();
        
        if (!title) {
            alert('Please enter a title for the agenda item.');
            return false;
        }
        
        if (!meetingId) {
            alert('Please select a meeting.');
            return false;
        }
        
        // Show loading indicator
        $('.btn-submit').html('<i class="fa fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
        return true;
    });
    
    // Add character counter for description
    const descriptionTextarea = $('#agendaitems-description');
    if (descriptionTextarea.length) {
        const maxLength = 2000;
        const counter = $('<small class="form-text text-muted float-right"></small>');
        descriptionTextarea.after(counter);
        
        function updateCounter() {
            const length = descriptionTextarea.val().length;
            counter.text(length + '/' + maxLength + ' characters');
            if (length > maxLength * 0.9) {
                counter.addClass('text-warning');
            } else {
                counter.removeClass('text-warning');
            }
        }
        
        descriptionTextarea.on('input', updateCounter);
        updateCounter();
    }
    
    // Select all/none for action items
    if ($('input[name="linked_action_items[]"]').length > 0) {
        const selectAllCheckbox = $('<div class="mb-2"><div class="form-check"><input type="checkbox" class="form-check-input" id="select_all_action_items"><label class="form-check-label" for="select_all_action_items"><small><strong>Select All / Deselect All</strong></small></label></div></div>');
        
        $('.bg-light .text-muted.mb-2').after(selectAllCheckbox);
        
        $('#select_all_action_items').on('change', function() {
            const isChecked = $(this).prop('checked');
            $('input[name="linked_action_items[]"]').prop('checked', isChecked);
        });
        
        // Update select all checkbox state when individual checkboxes change
        $('input[name="linked_action_items[]"]').on('change', function() {
            const totalCheckboxes = $('input[name="linked_action_items[]"]').length;
            const checkedCheckboxes = $('input[name="linked_action_items[]"]:checked').length;
            $('#select_all_action_items').prop('checked', totalCheckboxes === checkedCheckboxes);
        });
    }
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">