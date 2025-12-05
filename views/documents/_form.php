<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Meetings;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $form yii\widgets\ActiveForm */
/* @var $companyList array */

$this->registerCss("
    .help-block {
        color: red;
        font-weight: 500;
        margin-top: 2px;
    }
    .form-control:not(textarea),
    .form-select { 
        height: 42px !important; 
        padding: 8px 12px !important; 
        font-size: 0.95rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    }
    label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        font-size: 0.9rem;
    }
    .required-marker {
        color: #dc2626;
        margin-left: 2px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .file-upload-area {
        border: 2px dashed #d1d5db;
        border-radius: 8px;
        padding: 40px 20px;
        text-align: center;
        background-color: #f9fafb;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .file-upload-area:hover {
        border-color: #1a73e8;
        background-color: #f0f7ff;
    }
    .file-upload-area i {
        font-size: 2.5rem;
        color: #9ca3af;
        margin-bottom: 12px;
    }
    .file-upload-text {
        color: #374151;
        font-weight: 500;
        margin-bottom: 4px;
    }
    .file-upload-hint {
        color: #6b7280;
        font-size: 0.85rem;
    }
    .btn-primary {
        background-color: #1a73e8;
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        min-width: 140px;
    }
    .btn-primary:hover {
        background-color: #1557b0;
    }
    .btn-secondary {
        background-color: #fff;
        border: 1px solid #d1d5db;
        color: #374151;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        min-width: 140px;
    }
    .btn-secondary:hover {
        background-color: #f3f4f6;
    }
    .form-buttons {
        margin-top: 30px;
        display: flex;
        gap: 12px;
    }
    input[type='file'] {
        display: none;
    }
    .selected-file-info {
        margin-top: 12px;
        padding: 12px;
        background-color: #e0f2fe;
        border-radius: 6px;
        border: 1px solid #7dd3fc;
        display: none;
    }
    .selected-file-info.show {
        display: block;
    }
    .selected-file-name {
        color: #0c4a6e;
        font-weight: 500;
    }
");

// Determine company context
$user = Yii::$app->user->identity;
$companyId = $user->role === 'superadmin' ? ($model->company_id ?? null) : $user->company_id;

// Load meetings based on company
$meetingsList = [];
if ($companyId) {
    $meetingsList = ArrayHelper::map(
        Meetings::find()->where(['company_id' => $companyId])->all(),
        'id',
        'title'
    );
}

// JS URLs
$this->registerJs("
var getMeetingsUrl = '" . Url::to(['documents/get-meetings']) . "';

// When company changes (only for super admin)
$('#documents-company_id').change(function() {
    var companyId = $(this).val();
    $('#documents-meeting_id').html('<option value=\"\">None</option>');

    if (companyId) {
        $.ajax({
            url: getMeetingsUrl,
            type: 'GET',
            data: {company_id: companyId},
            dataType: 'json',
            success: function(data) {
                var options = '<option value=\"\">None</option>';
                $.each(data, function(index, meeting) {
                    options += '<option value=\"' + meeting.id + '\">' + meeting.title + '</option>';
                });
                $('#documents-meeting_id').html(options);
            }
        });
    }
});

// File upload interaction - Click
$('.file-upload-area').click(function(e) {
    e.preventDefault();
    $('#documents-file').click();
});

// File input change handler
$('#documents-file').change(function() {
    var fileName = $(this).val().split('\\\\').pop();
    if (fileName) {
        $('.selected-file-name').text(fileName);
        $('.selected-file-info').addClass('show');
    } else {
        $('.selected-file-info').removeClass('show');
    }
});

// Drag and Drop functionality
var dropArea = $('.file-upload-area');

// Prevent default drag behaviors
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.on(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
    });
});

// Highlight drop area when dragging over it
['dragenter', 'dragover'].forEach(eventName => {
    dropArea.on(eventName, function() {
        $(this).css({
            'border-color': '#1a73e8',
            'background-color': '#e3f2fd'
        });
    });
});

['dragleave', 'drop'].forEach(eventName => {
    dropArea.on(eventName, function() {
        $(this).css({
            'border-color': '#d1d5db',
            'background-color': '#f9fafb'
        });
    });
});

// Handle dropped files
dropArea.on('drop', function(e) {
    var dt = e.originalEvent.dataTransfer;
    var files = dt.files;
    
    if (files.length > 0) {
        // Set the file to the input
        var fileInput = document.getElementById('documents-file');
        fileInput.files = files;
        
        // Trigger change event to show selected file
        $('#documents-file').trigger('change');
    }
});
");
?>

<div class="document-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <!-- Document Title -->
    <div class="form-group">
        <?= $form->field($model, 'title')->textInput([
            'maxlength' => true, 
            'placeholder' => 'Enter document title'
        ])->label('Document Title <span class="required-marker">*</span>') ?>
    </div>

    <!-- Category -->
    <div class="form-group">
        <?= $form->field($model, 'category')->dropDownList(
            [
                '' => 'Select Category',
                'Board Documents' => 'Board Documents',
                'Board Papers' => 'Board Papers',
                'Minutes' => 'Minutes',
                'Financial' => 'Financial',
                'Legal' => 'Legal',
                'Policy' => 'Policy',
                'Reports' => 'Reports',
                'Correspondence' => 'Correspondence',
                'Other' => 'Other',
            ]
        )->label('Category <span class="required-marker">*</span>') ?>
    </div>

    <!-- Sub-Category -->
    <div class="form-group">
        <?= $form->field($model, 'sub_category')->textInput([
            'maxlength' => true,
            'placeholder' => 'Enter sub-category (e.g., Board Reports, Annual Report)'
        ])->label('Sub-Category') ?>
    </div>

    <!-- Status -->
    <div class="form-group">
        <?= $form->field($model, 'status')->dropDownList(
            Documents::getStatuses(),
            ['prompt' => 'Select Status']
        )->label('Status <span class="required-marker">*</span>') ?>
    </div>

    <!-- Confidentiality Level -->
    <div class="form-group">
        <?= $form->field($model, 'confidentiality_level')->dropDownList(
            Documents::getConfidentialityLevels(),
            ['prompt' => 'Select Confidentiality']
        )->label('Confidentiality <span class="required-marker">*</span>') ?>
    </div>

    <!-- Related Meeting (Optional) -->
    <div class="form-group">
        <?= $form->field($model, 'meeting_id')->dropDownList(
            $meetingsList,
            ['prompt' => 'None']
        )->label('Related Meeting (Optional)') ?>
    </div>

    <!-- File Upload -->
    <div class="form-group">
        <label>Upload File <span class="required-marker">*</span></label>
        <div class="file-upload-area">
            <i class="fas fa-cloud-upload-alt"></i>
            <div class="file-upload-text">Click to upload or drag and drop</div>
            <div class="file-upload-hint">PDF, DOC, DOCX, XLS, XLSX (max 50MB)</div>
        </div>
        <?= $form->field($model, 'file')->fileInput([
            'id' => 'documents-file',
            'accept' => '.pdf,.doc,.docx,.xlsx,.xls,.jpg,.png,.jpeg'
        ])->label(false) ?>
        <div class="selected-file-info">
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

    <!-- Hidden field for company_id -->
    <?php if ($user->role !== 'superadmin'): ?>
        <?= $form->field($model, 'company_id')->hiddenInput(['value' => $user->company_id])->label(false) ?>
    <?php else: ?>
        <div class="form-group">
            <?= $form->field($model, 'company_id')->dropDownList(
                $companyList,
                ['prompt' => 'Select Company/Branch']
            )->label('Company/Branch <span class="required-marker">*</span>') ?>
        </div>
    <?php endif; ?>

    <!-- Form Buttons -->
    <div class="form-buttons">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Upload Document' : 'Update Document',
            ['class' => 'btn btn-primary']
        ) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>