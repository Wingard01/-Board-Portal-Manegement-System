<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $form yii\widgets\ActiveForm */
/* @var $companyList array */
/* @var $boardList array */
/* @var $committeeList array */
/* @var $usersList array */

$this->registerCss("
    .help-block { color: red; font-weight: 500; margin-top: 2px; }
    .form-control:not(textarea), .form-select { 
        height: 42px !important; padding: 8px 12px !important; 
        font-size: 0.95rem; border: 1px solid #d1d5db; border-radius: 6px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1a73e8; box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }
    label { font-weight: 600; color: #374151; margin-bottom: 6px; font-size: 0.9rem; }
    .required-marker { color: #dc2626; margin-left: 2px; }
    .form-group { margin-bottom: 20px; }
    .file-upload-area {
        border: 2px dashed #d1d5db; border-radius: 8px; padding: 40px 20px;
        text-align: center; background-color: #f9fafb; cursor: pointer; transition: all 0.3s ease;
    }
    .file-upload-area:hover { border-color: #1a73e8; background-color: #f0f7ff; }
    .file-upload-area i { font-size: 2.5rem; color: #9ca3af; margin-bottom: 12px; }
    .visibility-dependent { display: none; margin-top: 15px; }
    .visibility-dependent.show { display: block; }
    .user-select-box {
        max-height: 200px; overflow-y: auto; border: 1px solid #d1d5db;
        border-radius: 6px; padding: 10px; background: #fff;
    }
    .user-checkbox-item {
        padding: 8px; border-bottom: 1px solid #f3f4f6;
        display: flex; align-items: center; gap: 8px;
    }
    .user-checkbox-item:last-child { border-bottom: none; }
    .user-checkbox-item:hover { background: #f9fafb; }
    .info-banner {
        background: #e0f2fe; border-left: 4px solid #0284c7;
        padding: 12px 16px; border-radius: 6px; margin-bottom: 20px;
    }
    .info-banner i { color: #0284c7; margin-right: 8px; }
");

$user = Yii::$app->user->identity;
$companyId = $user->role === 'superadmin' ? ($model->company_id ?? null) : $user->company_id;

// JavaScript for dynamic form behavior
$this->registerJs("
// Handle visibility type changes
$('#documents-visibility').change(function() {
    var visibility = $(this).val();
    
    // Hide all dependent sections
    $('.visibility-dependent').removeClass('show');
    
    // Show relevant section
    if (visibility === 'board') {
        $('#board-section').addClass('show');
    } else if (visibility === 'committee') {
        $('#committee-section').addClass('show');
    } else if (visibility === 'specific_users') {
        $('#users-section').addClass('show');
    }
});

// Trigger on page load
$('#documents-visibility').trigger('change');

// File upload interaction
$('.file-upload-area').click(function(e) {
    e.preventDefault();
    $('#documents-file').click();
});

$('#documents-file').change(function() {
    var fileName = $(this).val().split('\\\\').pop();
    if (fileName) {
        $('.selected-file-name').text(fileName);
        $('.selected-file-info').addClass('show');
    } else {
        $('.selected-file-info').removeClass('show');
    }
});

// Select all users checkbox
$('#select-all-users').change(function() {
    $('.user-checkbox').prop('checked', this.checked);
});

// Drag and drop
var dropArea = $('.file-upload-area');
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.on(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
    });
});
['dragenter', 'dragover'].forEach(eventName => {
    dropArea.on(eventName, function() {
        $(this).css({'border-color': '#1a73e8', 'background-color': '#e3f2fd'});
    });
});
['dragleave', 'drop'].forEach(eventName => {
    dropArea.on(eventName, function() {
        $(this).css({'border-color': '#d1d5db', 'background-color': '#f9fafb'});
    });
});
dropArea.on('drop', function(e) {
    var dt = e.originalEvent.dataTransfer;
    var files = dt.files;
    if (files.length > 0) {
        var fileInput = document.getElementById('documents-file');
        fileInput.files = files;
        $('#documents-file').trigger('change');
    }
});
");
?>

<div class="document-form">
    
    <div class="info-banner">
        <i class="fas fa-info-circle"></i>
        <strong>Document Visibility:</strong> Choose who can access this document. Documents must be approved and published before becoming visible to selected users.
    </div>

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">
        <div class="col-md-8">
            <!-- Document Title -->
            <div class="form-group">
                <?= $form->field($model, 'title')->textInput([
                    'maxlength' => true, 
                    'placeholder' => 'Enter document title'
                ])->label('Document Title <span class="required-marker">*</span>') ?>
            </div>

            <!-- Description -->
            <div class="form-group">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 4,
                    'placeholder' => 'Enter a brief description of the document'
                ])->label('Description') ?>
            </div>

            <!-- Category -->
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'category')->dropDownList([
                        '' => 'Select Category',
                        'Board Documents' => 'Board Documents',
                        'Board Papers' => 'Board Papers',
                        'Minutes' => 'Minutes',
                        'Resolutions' => 'Resolutions',
                        'Financial' => 'Financial',
                        'Legal' => 'Legal',
                        'Policy' => 'Policy',
                        'Reports' => 'Reports',
                        'Correspondence' => 'Correspondence',
                        'Other' => 'Other',
                    ])->label('Category <span class="required-marker">*</span>') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'sub_category')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'e.g., Annual Report, Q1 Minutes'
                    ])->label('Sub-Category') ?>
                </div>
            </div>

            <!-- File Upload -->
            <div class="form-group">
                <label>Upload File <span class="required-marker">*</span></label>
                <div class="file-upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <div class="file-upload-text">Click to upload or drag and drop</div>
                    <div class="file-upload-hint">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX (max 100MB)</div>
                </div>
                <?= $form->field($model, 'file')->fileInput([
                    'id' => 'documents-file',
                    'accept' => '.pdf,.doc,.docx,.xlsx,.xls,.ppt,.pptx,.jpg,.png,.jpeg'
                ])->label(false) ?>
                <div class="selected-file-info" style="display:none; margin-top: 12px; padding: 12px; background: #e0f2fe; border-radius: 6px; border: 1px solid #7dd3fc;">
                    <i class="fas fa-file"></i> <span class="selected-file-name"></span>
                </div>
                <?php if (!$model->isNewRecord && $model->file_path): ?>
                    <div class="mt-2 alert alert-info">
                        <strong>Current file:</strong> 
                        <?= Html::a($model->file_name, ['view-file', 'id' => $model->id], ['target' => '_blank']) ?>
                        <small class="d-block mt-1">Size: <?= Yii::$app->formatter->asShortSize($model->file_size) ?></small>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <div class="col-md-4">
            <!-- Visibility Settings Panel -->
            <div style="background: #f9fafb; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb;">
                <h5 style="margin-top: 0; color: #374151; font-size: 1rem;">
                    <i class="fas fa-eye"></i> Visibility & Access
                </h5>

                <!-- Visibility Type -->
                <div class="form-group">
                    <?= $form->field($model, 'visibility')->dropDownList(
                        Documents::getVisibilityOptions()
                    )->label('Who can access? <span class="required-marker">*</span>') ?>
                </div>

                <!-- Board Selection (conditional) -->
                <div id="board-section" class="visibility-dependent">
                    <?= $form->field($model, 'board_id')->dropDownList(
                        $boardList,
                        ['prompt' => 'Select Board']
                    )->label('Board <span class="required-marker">*</span>') ?>
                    <small class="text-muted">Only board members will have access</small>
                </div>

                <!-- Committee Selection (conditional) -->
                <div id="committee-section" class="visibility-dependent">
                    <?= $form->field($model, 'committee_id')->dropDownList(
                        $committeeList,
                        ['prompt' => 'Select Committee']
                    )->label('Committee <span class="required-marker">*</span>') ?>
                    <small class="text-muted">Only committee members will have access</small>
                </div>

                <!-- Specific Users Selection (conditional) -->
                <div id="users-section" class="visibility-dependent">
                    <label>Select Users <span class="required-marker">*</span></label>
                    <div class="user-select-box">
                        <div class="user-checkbox-item">
                            <input type="checkbox" id="select-all-users">
                            <label for="select-all-users" style="margin: 0; font-weight: 500;">
                                Select All
                            </label>
                        </div>
                        <?php foreach ($usersList as $userId => $userName): ?>
                            <div class="user-checkbox-item">
                                <input type="checkbox" 
                                       class="user-checkbox" 
                                       name="selected_users[]" 
                                       value="<?= $userId ?>"
                                       id="user-<?= $userId ?>"
                                       <?= isset($assignedUsers) && in_array($userId, $assignedUsers) ? 'checked' : '' ?>>
                                <label for="user-<?= $userId ?>" style="margin: 0; cursor: pointer;">
                                    <?= Html::encode($userName) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <small class="text-muted d-block mt-2">Only selected users will have access</small>
                </div>

                <!-- Confidentiality Level -->
                <div class="form-group mt-3">
                    <?= $form->field($model, 'confidentiality_level')->dropDownList(
                        Documents::getConfidentialityLevels()
                    )->label('Confidentiality') ?>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <?= $form->field($model, 'status')->dropDownList(
                        Documents::getStatuses()
                    )->label('Status') ?>
                </div>

                <!-- Related Meeting (Optional) -->
                <div class="form-group">
                    <?= $form->field($model, 'meeting_id')->dropDownList(
                        [], // Will be populated via AJAX
                        ['prompt' => 'None']
                    )->label('Related Meeting') ?>
                </div>

                <!-- Company (for superadmin only) -->
                <?php if ($user->role === 'superadmin'): ?>
                    <div class="form-group">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $companyList,
                            ['prompt' => 'Select Company']
                        )->label('Company <span class="required-marker">*</span>') ?>
                    </div>
                <?php else: ?>
                    <?= $form->field($model, 'company_id')->hiddenInput(['value' => $user->company_id])->label(false) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Form Buttons -->
    <div style="margin-top: 30px; display: flex; gap: 12px;">
        <?= Html::submitButton(
            '<i class="fas fa-save"></i> ' . ($model->isNewRecord ? 'Upload Document' : 'Update Document'),
            ['class' => 'btn btn-primary']
        ) ?>
        <?= Html::a(
            '<i class="fas fa-times"></i> Cancel',
            ['index'],
            ['class' => 'btn btn-secondary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>