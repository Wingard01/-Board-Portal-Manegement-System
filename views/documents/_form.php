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
/* @var $meetingList array */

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
    .access-info-box {
        background: #fef3c7; border-left: 4px solid #f59e0b;
        padding: 12px 16px; border-radius: 6px; margin-top: 10px;
        font-size: 0.85rem;
        display: none;
    }
    .access-info-box.show {
        display: block;
    }
    .access-info-box strong { color: #92400e; }
");

$user = Yii::$app->user->identity;
$companyId = $user->role === 'superadmin' ? ($model->company_id ?? null) : $user->company_id;

// JavaScript for dynamic form behavior
$this->registerJs("
// Category to Visibility Mapping
var categoryAccessMap = {
    'Board Documents': 'board',
    'Board Papers': 'board',
    'Minutes': 'board',
    'Resolutions': 'board',
    'Committee Documents': 'committee',
    'Executive Documents': 'executive',
    'Shareholder Documents': 'shareholders',
    'Financial Documents': 'committee',
    'Legal Documents': 'board',
    'Compliance Documents': 'committee',
    'Audit Documents': 'committee',
    'Governance Documents': 'board',
    'Strategic Planning Documents': 'executive',
    'Reports': 'executive',
    'Correspondence': 'all_company',
    'Policy': 'all_company',
    'Other': 'all_company'
};

// Access info text mapping
var accessInfoMap = {
    'board': 'Only Board Members and Company Secretary will have access to this document.',
    'committee': 'Only Committee Members, CEO, and Company Secretary will have access to this document.',
    'executive': 'Only Executive Team (CEO, CFO, COO, CTO, CHRO) and Company Secretary will have access.',
    'shareholders': 'Only Shareholders, Board Members, and Company Secretary will have access.',
    'all_company': 'All company users will have access to this document.',
    'specific_users': 'Only the users you select will have access to this document.'
};

// Handle category change - auto-suggest visibility
$('#documents-category').change(function() {
    var category = $(this).val();
    var suggestedVisibility = categoryAccessMap[category];
    
    if (suggestedVisibility) {
        $('#documents-visibility').val(suggestedVisibility);
        $('#documents-visibility').trigger('change');
        
        // Show a subtle notification
        showAccessInfo(suggestedVisibility);
    }
});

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
    
    // Show access info
    showAccessInfo(visibility);
});

// Show access information
function showAccessInfo(visibility) {
    var infoText = accessInfoMap[visibility];
    if (infoText) {
        $('#access-info-text').html('<strong>Access:</strong> ' + infoText);
        $('#access-info-box').addClass('show');
    } else {
        $('#access-info-box').removeClass('show');
    }
}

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
                        // Main Categories
                        'Board Documents' => 'Board Documents',
                        'Committee Documents' => 'Committee Documents',
                        'Executive Documents' => 'Executive Documents',
                        'Shareholder Documents' => 'Shareholder Documents',
                        'Financial Documents' => 'Financial Documents',
                        'Legal Documents' => 'Legal Documents',
                        'Compliance Documents' => 'Compliance Documents',
                        'Audit Documents' => 'Audit Documents',
                        'Governance Documents' => 'Governance Documents',
                        'Strategic Planning Documents' => 'Strategic Planning Documents',
                        // Sub Categories
                        'Board Papers' => 'Board Papers',
                        'Minutes' => 'Minutes',
                        'Resolutions' => 'Resolutions',
                        'Reports' => 'Reports',
                        'Correspondence' => 'Correspondence',
                        'Policy' => 'Policy',
                        'Other' => 'Other',
                    ])->label('Category <span class="required-marker">*</span>') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'sub_category')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'e.g., Annual Report, Q1 Minutes'
                    ])->label('Sub-Category (Optional)') ?>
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
                    <?= $form->field($model, 'visibility')->dropDownList([
                        '' => 'Select Access Type',
                        'all_company' => 'All Company Users',
                        'board' => 'Board Members Only',
                        'committee' => 'Specific Committee',
                        'executive' => 'Executive Team',
                        'shareholders' => 'Shareholders',
                        'specific_users' => 'Specific Users',
                    ])->label('Who can access? <span class="required-marker">*</span>') ?>
                    
                    <!-- Access Info Box -->
                    <div id="access-info-box" class="access-info-box">
                        <span id="access-info-text"></span>
                    </div>
                </div>

                <!-- Board Selection (conditional) -->
                <div id="board-section" class="visibility-dependent">
                    <?= $form->field($model, 'board_id')->dropDownList(
                        $boardList,
                        ['prompt' => 'Select Board']
                    )->label('Board <span class="required-marker">*</span>') ?>
                    <small class="text-muted">
                        <i class="fas fa-users"></i> Only board members will have access
                    </small>
                </div>

                <!-- Committee Selection (conditional) -->
                <div id="committee-section" class="visibility-dependent">
                    <?= $form->field($model, 'committee_id')->dropDownList(
                        $committeeList,
                        ['prompt' => 'Select Committee']
                    )->label('Committee <span class="required-marker">*</span>') ?>
                    <small class="text-muted">
                        <i class="fas fa-user-tie"></i> Only committee members will have access
                    </small>
                </div>

                <!-- Specific Users Selection (conditional) -->
                <div id="users-section" class="visibility-dependent">
                    <label>Select Users <span class="required-marker">*</span></label>
                    <div class="user-select-box">
                        <div class="user-checkbox-item">
                            <input type="checkbox" id="select-all-users">
                            <label for="select-all-users" style="margin: 0; font-weight: 500;">
                                <i class="fas fa-check-double"></i> Select All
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
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-user-check"></i> Only selected users will have access
                    </small>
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

                <!-- Related Meeting -->
                <div class="form-group">
                    <?= $form->field($model, 'meeting_id')->dropDownList(
                        $meetingList,
                        ['prompt' => 'None']
                    )->label('Related Meeting (Optional)') ?>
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
        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-danger']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>