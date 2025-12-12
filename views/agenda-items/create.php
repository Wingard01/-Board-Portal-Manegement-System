<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaItems */
/* @var $meeting app\models\Meetings */
/* @var $actionItems app\models\ActionItems[] */

$this->title = 'Add Agenda Item to ' . $meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = 'Add Agenda Item';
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
    
    /* File upload styling */
    .file-upload-info {
        background-color: #f8f9fa;
        border: 1px dashed #dee2e6;
        border-radius: 4px;
        padding: 10px;
        margin-top: 5px;
    }
    
    .file-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }
    
    .file-list li {
        padding: 4px 0;
        border-bottom: 1px solid #eee;
    }
    
    .file-list li:last-child {
        border-bottom: none;
    }
    
    .file-icon {
        margin-right: 5px;
    }
    
    .pdf-icon { color: #e74c3c; }
    .word-icon { color: #2b579a; }
    .excel-icon { color: #217346; }
    .image-icon { color: #3498db; }
    .generic-icon { color: #6c757d; }
    
    /* File upload preview */
    .file-upload-container {
        margin-top: 10px;
    }
    
    .file-preview {
        display: flex;
        align-items: center;
        padding: 8px;
        background-color: #f8f9fa;
        border-radius: 4px;
        margin-bottom: 5px;
    }
    
    .file-preview-icon {
        font-size: 1.2rem;
        margin-right: 10px;
    }
    
    .file-preview-info {
        flex-grow: 1;
    }
    
    .file-preview-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: #333;
    }
    
    .file-preview-size {
        font-size: 0.8rem;
        color: #6c757d;
    }
</style>

<div class="agenda-items-create">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-plus"></i>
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
                            <div class="value"><?= Html::encode($meeting->title) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label>Meeting Time</label>
                            <div class="value">
                                <?= $meeting->start_time ? Yii::$app->formatter->asDate($meeting->start_time) . ' ' . Yii::$app->formatter->asTime($meeting->start_time, 'short') : 'Not set' ?>
                                <?= $meeting->end_time ? ' - ' . Yii::$app->formatter->asTime($meeting->end_time, 'short') : '' ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $form = ActiveForm::begin([
                    'options' => [
                        'class' => 'agenda-items-form',
                        'enctype' => 'multipart/form-data' // Important for file uploads
                    ],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <?= $form->field($model, 'meeting_id')->hiddenInput()->label(false) ?>

                <!-- Two Column Layout -->
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Title -->
                        <div class="form-group">
                            <?= $form->field($model, 'title')
                                ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => 'Enter agenda item title...',
                                    'class' => 'form-control'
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
                    <!--     <div class="form-group">
                            < ?= $form->field($model, 'status')
                                ->dropDownList([
                                    'pending' => 'Pending',
                                    'in_progress' => 'In Progress',
                                    'completed' => 'Completed',
                                    'deferred' => 'Deferred',
                                    'cancelled' => 'Cancelled'
                                ], [
                                    'class' => 'form-control form-select',
                                    'prompt' => 'Select Status'
                                ])->label('Status') ?>
                        </div> -->

                        <!-- Time Allocation (Optional) -->
                        <div class="form-group">
                            <?= $form->field($model, 'estimated_duration')
                                ->textInput([
                                    'type' => 'number',
                                    'min' => '1',
                                    'max' => '480',
                                    'placeholder' => 'Minutes',
                                    'class' => 'form-control'
                                ])
                                ->label('Estimated Duration (optional)') ?>
                            <div class="field-hint">Optional: Estimated time needed for this agenda item (1-480 minutes)</div>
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
                                <?= $form->field($model, 'presenter')
                                    ->textInput([
                                        'maxlength' => true,
                                        'placeholder' => 'Name of person presenting this item',
                                        'class' => 'form-control'
                                    ])
                                    ->label('Presenter / Owner') ?>
                            </div>
                        </div>
                       <!--  <div class="col-md-6">
                            <div class="form-group">
                                < ?= $form->field($model, 'documentFile')
                                    ->fileInput([
                                        'class' => 'form-control',
                                        'id' => 'document-file-input'
                                    ])
                                    ->label('Supporting Document') ?>
                                <div class="field-hint">Upload any supporting document (PDF, Word, Excel, Images, etc.) - Max 10MB</div>
                                <div id="file-preview-container" class="file-upload-container"></div>
                            </div>
                        </div> -->
                    </div>
                </div>

                <!-- Link Existing Action Items -->
                <?php if (isset($actionItems) && !empty($actionItems)): ?>
                <div class="form-group">
                    <label>Link Existing Action Items (Optional)</label>
                    <div class="bg-light p-3 rounded border">
                        <small class="text-muted d-block mb-2">Select action items from this meeting to link to this agenda item:</small>
                        <div class="row">
                            <?php foreach ($actionItems as $actionItem): ?>
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           class="form-check-input" 
                                           name="AgendaItems[linked_action_items][]" 
                                           value="<?= $actionItem->id ?>"
                                           id="action_item_<?= $actionItem->id ?>"
                                           <?= ($actionItem->agenda_item_id == $model->id) ? 'checked' : '' ?>>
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
                        </div>
                        <div class="field-hint mt-2">
                            Check the boxes to link existing action items to this agenda item.
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="form-group">
                    <label>Link Existing Action Items (Optional)</label>
                    <div class="bg-light p-3 rounded border">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle"></i> No action items have been created for this meeting yet.
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Form Actions -->
                <div class="form-actions">
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['index', 'meeting_id' => $meeting->id],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::submitButton(
                        '<i class="fa fa-save"></i> Create Agenda Item',
                        ['class' => 'btn btn-submit']
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for enhanced form functionality
$js = <<<JS
$(document).ready(function() {
    // File upload preview
    $('#document-file-input').on('change', function() {
        const file = this.files[0];
        const previewContainer = $('#file-preview-container');
        previewContainer.empty();
        
        if (file) {
            const maxSize = 10 * 1024 * 1024; // 10MB
            
            // Check file size
            if (file.size > maxSize) {
                alert('File "' + file.name + '" exceeds the maximum size of 10MB.');
                this.value = '';
                previewContainer.empty();
                return;
            }
            
            // Determine file type icon
            let iconClass = 'generic-icon';
            let icon = 'fa-file';
            
            if (file.type.includes('pdf')) {
                iconClass = 'pdf-icon';
                icon = 'fa-file-pdf';
            } else if (file.type.includes('word') || file.type.includes('doc')) {
                iconClass = 'word-icon';
                icon = 'fa-file-word';
            } else if (file.type.includes('excel') || file.type.includes('sheet')) {
                iconClass = 'excel-icon';
                icon = 'fa-file-excel';
            } else if (file.type.includes('image')) {
                iconClass = 'image-icon';
                icon = 'fa-file-image';
            } else if (file.type.includes('zip') || file.type.includes('rar') || file.type.includes('7z')) {
                icon = 'fa-file-archive';
                iconClass = 'warning';
            }
            
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const preview = $('<div class="file-preview">' +
                '<div class="file-preview-icon"><i class="fas ' + icon + ' ' + iconClass + '"></i></div>' +
                '<div class="file-preview-info">' +
                    '<div class="file-preview-name">' + file.name + '</div>' +
                    '<div class="file-preview-size">' + fileSize + ' MB</div>' +
                '</div>' +
            '</div>');
            
            previewContainer.append(preview);
        }
    });
    
    // Form validation
    $('form').on('submit', function() {
        const title = $('#agendaitems-title').val().trim();
        
        if (!title) {
            alert('Please enter a title for the agenda item.');
            return false;
        }
        
        // Check file size before submit
        const fileInput = $('#document-file-input')[0];
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const maxSize = 10 * 1024 * 1024; // 10MB
            
            if (file.size > maxSize) {
                alert('File "' + file.name + '" exceeds the maximum size of 10MB.');
                return false;
            }
        }
        
        // Show loading indicator
        $('.btn-submit').html('<i class="fa fa-spinner fa-spin"></i> Creating...').prop('disabled', true);
        return true;
    });
    
    // Add character counter for description
    const descriptionTextarea = $('#agendaitems-description');
    if (descriptionTextarea.length) {
        const maxLength = 5000;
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
    if ($('input[name*="linked_action_items"]').length > 0) {
        const selectAllCheckbox = $('<div class="mb-2"><div class="form-check"><input type="checkbox" class="form-check-input" id="select_all_action_items"><label class="form-check-label" for="select_all_action_items"><small><strong>Select All / Deselect All</strong></small></label></div></div>');
        
        $('.bg-light .text-muted.mb-2').after(selectAllCheckbox);
        
        $('#select_all_action_items').on('change', function() {
            const isChecked = $(this).prop('checked');
            $('input[name*="linked_action_items"]').prop('checked', isChecked);
        });
        
        // Update select all checkbox state when individual checkboxes change
        $('input[name*="linked_action_items"]').on('change', function() {
            const totalCheckboxes = $('input[name*="linked_action_items"]').length;
            const checkedCheckboxes = $('input[name*="linked_action_items"]:checked').length;
            $('#select_all_action_items').prop('checked', totalCheckboxes === checkedCheckboxes);
        });
        
        // Initialize select all checkbox
        const totalCheckboxes = $('input[name*="linked_action_items"]').length;
        const checkedCheckboxes = $('input[name*="linked_action_items"]:checked').length;
        $('#select_all_action_items').prop('checked', totalCheckboxes === checkedCheckboxes);
    }
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">