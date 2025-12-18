<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $meeting app\models\Meetings */

$this->title = 'Upload Document for Meeting';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['meetings/view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.upload-meeting-form .card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.upload-meeting-form .card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
}

.upload-meeting-form .meeting-info {
    background-color: #f0f7ff;
    border-left: 4px solid #1a73e8;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.upload-meeting-form .meeting-info h5 {
    color: #1a73e8;
    font-weight: 600;
    margin-bottom: 5px;
}

.upload-meeting-form .meeting-details {
    color: #4b5563;
    font-size: 0.9rem;
}

.upload-meeting-form .form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    display: block;
}

.upload-meeting-form .form-control, .upload-meeting-form .form-select {
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 10px 12px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.upload-meeting-form .form-control:focus, .upload-meeting-form .form-select:focus {
    border-color: #1a73e8;
    box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
}

.upload-meeting-form .file-upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 8px;
    padding: 40px 20px;
    text-align: center;
    background-color: #f9fafb;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.upload-meeting-form .file-upload-area:hover {
    border-color: #1a73e8;
    background-color: #f0f7ff;
}

.upload-meeting-form .file-upload-area.dragover {
    border-color: #1a73e8;
    background-color: #e8f0fe;
}

.upload-meeting-form .file-upload-icon {
    font-size: 48px;
    color: #9ca3af;
    margin-bottom: 15px;
    transition: color 0.3s ease;
}

.upload-meeting-form .file-upload-area:hover .file-upload-icon {
    color: #1a73e8;
}

.upload-meeting-form .file-upload-text h5 {
    color: #374151;
    font-weight: 600;
    margin-bottom: 5px;
}

.upload-meeting-form .file-upload-text p {
    color: #6b7280;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.upload-meeting-form .file-upload-hint {
    color: #9ca3af;
    font-size: 0.85rem;
    margin-top: 5px;
}

.upload-meeting-form .file-preview {
    margin-top: 15px;
    padding: 15px;
    background-color: #f9fafb;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
}

.upload-meeting-form .file-preview-item {
    display: flex;
    align-items: center;
    padding: 10px;
    background-color: white;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    margin-bottom: 10px;
}

.upload-meeting-form .file-preview-item:last-child {
    margin-bottom: 0;
}

.upload-meeting-form .file-icon {
    width: 40px;
    height: 40px;
    background-color: #e3f2fd;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    color: #1a73e8;
    font-size: 1.2rem;
}

.upload-meeting-form .file-info {
    flex-grow: 1;
}

.upload-meeting-form .file-name {
    font-weight: 600;
    color: #111827;
    margin-bottom: 2px;
}

.upload-meeting-form .file-size {
    color: #6b7280;
    font-size: 0.85rem;
}

.upload-meeting-form .file-remove {
    color: #dc2626;
    cursor: pointer;
    padding: 5px;
    transition: all 0.2s ease;
}

.upload-meeting-form .file-remove:hover {
    color: #b91c1c;
    transform: scale(1.1);
}

.upload-meeting-form .btn-upload {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 12px 30px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.upload-meeting-form .btn-upload:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.upload-meeting-form .btn-cancel {
    border: 2px solid #d1d5db;
    background-color: white;
    color: #374151;
    font-weight: 600;
    padding: 10px 25px;
    transition: all 0.3s ease;
}

.upload-meeting-form .btn-cancel:hover {
    border-color: #9ca3af;
    background-color: #f9fafb;
}

.upload-meeting-form .required-asterisk {
    color: #dc2626;
    margin-left: 2px;
}

.upload-meeting-form .form-group {
    margin-bottom: 1.5rem;
}

.upload-meeting-form .alert {
    border-radius: 8px;
    border: none;
    margin-bottom: 20px;
}

/* Fix for file input */
.upload-meeting-form .file-input-wrapper {
    position: relative;
    width: 100%;
}

.upload-meeting-form .custom-file-input {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}
CSS;

$this->registerCss($css);
?>

<div class="upload-meeting-form">
    <div class="card">
        <div class="card-header text-white">
            <h4 class="mb-0">
                <i class="fas fa-file-upload me-2"></i>
                Upload Document for Meeting
            </h4>
        </div>
        
        <div class="card-body">
            <!-- Meeting Information -->
            <div class="meeting-info">
                <h5>
                    <i class="fas fa-calendar-alt me-2"></i>
                    Meeting: <?= Html::encode($meeting->title) ?>
                </h5>
                <div class="meeting-details">
                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="far fa-calendar me-2"></i>Date:</strong> 
                            <?= Yii::$app->formatter->asDate($meeting->start_time) ?>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="far fa-clock me-2"></i>Time:</strong> 
                            <?= Yii::$app->formatter->asTime($meeting->start_time) ?>
                            <?php if ($meeting->end_time): ?>
                                - <?= Yii::$app->formatter->asTime($meeting->end_time) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($meeting->location): ?>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <strong><i class="fas fa-map-marker-alt me-2"></i>Location:</strong> 
                            <?= Html::encode($meeting->location) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Information Alert -->
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Note:</strong> This document will be automatically linked to the meeting 
                and will also appear in the main Documents module.
            </div>

            <?php $form = ActiveForm::begin([
                'id' => 'upload-form',
                'options' => [
                    'enctype' => 'multipart/form-data',
                    'class' => 'needs-validation'
                ],
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label'],
                ],
            ]); ?>

            <!-- Hidden fields -->
            <?= $form->field($model, 'meeting_id')->hiddenInput(['value' => $meeting->id])->label(false) ?>
            <?php if ($model->company_id): ?>
                <?= $form->field($model, 'company_id')->hiddenInput()->label(false) ?>
            <?php endif; ?>
            <?= $form->field($model, 'category')->hiddenInput(['value' => 'Meeting Documents'])->label(false) ?>
            <?= $form->field($model, 'document_type')->hiddenInput(['value' => 'Meeting Related'])->label(false) ?>
            <?= $form->field($model, 'status')->hiddenInput(['value' => 'draft'])->label(false) ?>
            <?= $form->field($model, 'approval_status')->hiddenInput(['value' => 'pending'])->label(false) ?>

            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'title', [
                        'template' => '{label}<span class="required-asterisk">*</span>{input}{error}{hint}'
                    ])->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Enter document title',
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'description')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Enter a brief description of the document',
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'sub_category')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'e.g., Agenda, Minutes, Presentation, Report',
                        'class' => 'form-control'
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'visibility', [
                        'template' => '{label}<span class="required-asterisk">*</span>{input}{error}{hint}'
                    ])->dropDownList($model::getVisibilityOptions(), [
                        'prompt' => 'Select visibility...',
                        'class' => 'form-select'
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'confidentiality_level')->dropDownList($model::getConfidentialityLevels(), [
                        'prompt' => 'Select confidentiality level...',
                        'class' => 'form-select'
                    ]) ?>
                </div>
            </div>

            <!-- File Upload Area -->
            <div class="form-group">
                <label class="form-label">
                    Upload File <span class="required-asterisk">*</span>
                </label>
                
                <div class="file-input-wrapper">
                    <div class="file-upload-area" id="file-upload-area">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">
                            <h5>Click to upload or drag and drop</h5>
                            <p>PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX (max 100MB)</p>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="browse-btn">
                            <i class="fas fa-folder-open me-2"></i>Browse Files
                        </button>
                        
                        <!-- File input field -->
                        <?= $form->field($model, 'file', [
                            'template' => '{input}',
                            'options' => ['class' => 'mb-0']
                        ])->fileInput([
                            'class' => 'custom-file-input',
                            'id' => 'document-file',
                            'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx'
                        ]) ?>
                    </div>
                </div>
                
                <div class="file-preview d-none" id="file-preview">
                    <h6 class="mb-3"><i class="fas fa-file me-2"></i>Selected File</h6>
                    <div class="file-preview-item" id="file-preview-item">
                        <div class="file-icon">
                            <i class="fas fa-file"></i>
                        </div>
                        <div class="file-info">
                            <div class="file-name" id="file-name">No file selected</div>
                            <div class="file-size" id="file-size"></div>
                        </div>
                        <div class="file-remove" id="file-remove">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                </div>
                
                <div class="file-upload-hint">
                    <i class="fas fa-info-circle me-1"></i>
                    Supported formats: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX. Maximum file size: 100MB
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-group mt-5 pt-4 border-top">
                <div class="d-flex gap-3 justify-content-end">
                    <?= Html::a('<i class="fas fa-times me-2"></i> Cancel', 
                        ['meetings/view', 'id' => $meeting->id], 
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::submitButton('<i class="fas fa-upload me-2"></i> Upload Document', [
                        'class' => 'btn btn-upload',
                        'id' => 'upload-btn'
                    ]) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
$js = <<<JS
$(document).ready(function() {
    const fileInput = $('#document-file');
    const uploadArea = $('#file-upload-area');
    const browseBtn = $('#browse-btn');
    const filePreview = $('#file-preview');
    const fileName = $('#file-name');
    const fileSize = $('#file-size');
    const fileRemove = $('#file-remove');
    const uploadBtn = $('#upload-btn');
    const uploadForm = $('#upload-form');

    // Browse button click
    browseBtn.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        fileInput.click();
    });

    // Upload area click
    uploadArea.on('click', function(e) {
        // Don't trigger if clicking on the browse button
        if (!$(e.target).closest('#browse-btn').length) {
            fileInput.click();
        }
    });

    // Drag and drop functionality
    uploadArea.on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.addClass('dragover');
    });

    uploadArea.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.removeClass('dragover');
    });

    uploadArea.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadArea.removeClass('dragover');
        
        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            // Create a new DataTransfer to set files
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(files[0]);
            fileInput[0].files = dataTransfer.files;
            
            // Trigger change event
            fileInput.trigger('change');
        }
    });

    // File input change
    fileInput.on('change', function(e) {
        if (this.files && this.files[0]) {
            updateFilePreview(this.files[0]);
        }
    });

    // File remove
    fileRemove.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Clear file input
        fileInput.val('');
        
        // Reset to original file input
        fileInput[0].files = new DataTransfer().files;
        
        // Show upload area, hide preview
        filePreview.addClass('d-none');
        uploadArea.removeClass('d-none');
        
        // Reset preview text
        fileName.text('No file selected');
        fileSize.text('');
    });

    // Update file preview
    function updateFilePreview(file) {
        const fileExt = file.name.split('.').pop().toLowerCase();
        const fileIcon = getFileIcon(fileExt);
        const formattedSize = formatFileSize(file.size);
        
        // Update preview
        $('#file-preview-item .file-icon i').attr('class', fileIcon);
        fileName.text(file.name);
        fileSize.text(formattedSize);
        
        // Show preview, hide upload area
        filePreview.removeClass('d-none');
        uploadArea.addClass('d-none');
    }

    // Get file icon based on extension
    function getFileIcon(ext) {
        const icons = {
            'pdf': 'fas fa-file-pdf text-danger',
            'doc': 'fas fa-file-word text-primary',
            'docx': 'fas fa-file-word text-primary',
            'xls': 'fas fa-file-excel text-success',
            'xlsx': 'fas fa-file-excel text-success',
            'ppt': 'fas fa-file-powerpoint text-warning',
            'pptx': 'fas fa-file-powerpoint text-warning',
            'txt': 'fas fa-file-alt text-secondary',
            'zip': 'fas fa-file-archive text-warning',
            'rar': 'fas fa-file-archive text-warning',
            'jpg': 'fas fa-file-image text-success',
            'jpeg': 'fas fa-file-image text-success',
            'png': 'fas fa-file-image text-success',
            'gif': 'fas fa-file-image text-success'
        };
        return icons[ext] || 'fas fa-file text-secondary';
    }

    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Form validation
    uploadForm.on('submit', function(e) {
        const title = $('#documents-title').val().trim();
        const selectedFile = fileInput[0].files[0];
        const visibility = $('#documents-visibility').val();
        
        // Validate title
        if (!title) {
            alert('Please enter a document title.');
            $('#documents-title').focus();
            return false;
        }
        
        // Validate file
        if (!selectedFile) {
            alert('Please select a file to upload.');
            filePreview.addClass('d-none');
            uploadArea.removeClass('d-none');
            return false;
        }
        
        // Validate file size (100MB)
        const maxSize = 100 * 1024 * 1024; // 100MB in bytes
        if (selectedFile.size > maxSize) {
            alert('File size exceeds 100MB limit. Please choose a smaller file.');
            return false;
        }
        
        // Validate file type
        const validExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        const fileExt = selectedFile.name.split('.').pop().toLowerCase();
        if (!validExtensions.includes(fileExt)) {
            alert('Invalid file type. Please upload only PDF, Word, Excel, or PowerPoint files.');
            return false;
        }
        
        // Validate visibility
        if (!visibility) {
            alert('Please select document visibility.');
            $('#documents-visibility').focus();
            return false;
        }
        
        // Show loading state
        uploadBtn.prop('disabled', true)
               .html('<i class="fas fa-spinner fa-spin me-2"></i> Uploading...');
        
        return true;
    });

    // Auto-focus title field
    setTimeout(function() {
        $('#documents-title').focus();
    }, 100);
});
JS;

$this->registerJs($js);
?>