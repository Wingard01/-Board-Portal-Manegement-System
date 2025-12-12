<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\ActionItems */
/* @var $form yii\widgets\ActiveForm */
/* @var $agendaItems app\models\AgendaItems[] */
/* @var $meetings app\models\Meetings[] */
/* @var $users app\models\Users[] */
/* @var $companies app\models\Company[] */

$this->title = $model->isNewRecord ? 'Add New Action Item' : 'Update Action Item';
$this->params['breadcrumbs'][] = ['label' => 'Action Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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
    
    /* File upload styles */
    .file-upload-container {
        margin-top: 20px;
    }
    
    .file-upload-wrapper {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }
    
    .file-upload-wrapper:hover {
        border-color: #1a73e8;
        background-color: #e3f2fd;
    }
    
    .file-upload-wrapper.dragover {
        border-color: #1a73e8;
        background-color: #e3f2fd;
    }
    
    .upload-icon {
        font-size: 3rem;
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .upload-text {
        font-size: 1rem;
        color: #495057;
        margin-bottom: 10px;
    }
    
    .upload-hint {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 15px;
    }
    
    .file-input-wrapper {
        position: relative;
        display: inline-block;
    }
    
    .file-input-wrapper input[type="file"] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .file-upload-button {
        background-color: #1a73e8;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .file-upload-button:hover {
        background-color: #0d62d9;
    }
    
    .file-preview {
        margin-top: 15px;
        display: none;
    }
    
    .file-preview.active {
        display: block;
    }
    
    /* File list styles */
    .file-list-container {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        border: 1px solid #dee2e6;
    }
    
    .file-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #dee2e6;
    }
    
    .file-list-title {
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .file-count {
        background-color: #1a73e8;
        color: white;
        font-size: 0.75rem;
        padding: 2px 8px;
        border-radius: 12px;
        font-weight: 500;
    }
    
    .clear-all-btn {
        background: none;
        border: 1px solid #dc3545;
        color: #dc3545;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .clear-all-btn:hover {
        background-color: #dc3545;
        color: white;
    }
    
    .file-list {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .file-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px;
        border-bottom: 1px solid #e9ecef;
        transition: background-color 0.2s ease;
    }
    
    .file-list-item:hover {
        background-color: #e9ecef;
    }
    
    .file-list-item:last-child {
        border-bottom: none;
    }
    
    .file-item-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }
    
    .file-icon {
        font-size: 1.5rem;
        color: #6c757d;
        min-width: 30px;
        text-align: center;
    }
    
    .file-details {
        flex: 1;
        min-width: 0;
    }
    
    .file-name {
        font-weight: 500;
        color: #495057;
        margin-bottom: 4px;
        word-break: break-all;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .file-size {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .file-number {
        background-color: #e3f2fd;
        color: #1a73e8;
        font-size: 0.75rem;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
    
    .remove-file-btn {
        background: none;
        border: none;
        color: #dc3545;
        cursor: pointer;
        font-size: 1.2rem;
        padding: 4px;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .remove-file-btn:hover {
        background-color: rgba(220, 53, 69, 0.1);
    }
    
    .existing-files-container {
        margin-top: 20px;
    }
    
    .existing-files-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #28a745;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .existing-file-list {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        padding: 15px;
    }
    
    .existing-file-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px;
        border-bottom: 1px solid rgba(40, 167, 69, 0.2);
    }
    
    .existing-file-item:last-child {
        border-bottom: none;
    }
    
    .existing-file-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }
    
    .existing-file-icon {
        color: #28a745;
        font-size: 1.5rem;
        min-width: 30px;
        text-align: center;
    }
    
    .existing-file-name {
        color: #155724;
        font-weight: 500;
        word-break: break-all;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .file-upload-wrapper {
            padding: 15px;
        }
        
        .upload-icon {
            font-size: 2.5rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit, .btn-cancel {
            width: 100%;
        }
        
        .file-list-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .file-list-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .file-item-info {
            width: 100%;
        }
        
        .remove-file-btn {
            align-self: flex-end;
        }
    }
</style>

<div class="action-items-create">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa <?= $model->isNewRecord ? 'fa-plus' : 'fa-edit' ?>"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <?php $form = ActiveForm::begin([
                    'options' => [
                        'class' => 'action-items-form',
                        'enctype' => 'multipart/form-data' // Important for file uploads
                    ],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <!-- Two Column Layout -->
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Company -->
                        <div class="form-group">
                            <?= $form->field($model, 'company_id')
                                ->dropDownList(
                                    ArrayHelper::map($companies, 'id', 'name'),
                                    [
                                        'prompt' => 'Select Company',
                                        'class' => 'form-control form-select'
                                    ]
                                )->label('Company') ?>
                        </div>

                        <!-- Meeting -->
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

                        <!-- Assigned User -->
                        <div class="form-group">
                            <?= $form->field($model, 'assigned_to')
                                ->dropDownList(
                                    ArrayHelper::map($users, 'id', 'username'),
                                    [
                                        'prompt' => 'Assign to User (optional)',
                                        'class' => 'form-control form-select'
                                    ]
                                )->label('Assigned To') ?>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Agenda Item -->
                        <div class="form-group">
                            <?= $form->field($model, 'agenda_item_id')
                                ->dropDownList(
                                    ArrayHelper::map($agendaItems, 'id', 'title'),
                                    [
                                        'prompt' => 'Select Agenda Item (optional)',
                                        'class' => 'form-control form-select'
                                    ]
                                )->label('Agenda Item') ?>
                        </div>

                        <!-- Status -->
                       <!--  <div class="form-group">
                            < ?= $form->field($model, 'status')
                                ->dropDownList([
                                    'pending' => 'Pending',
                                    'in_progress' => 'In Progress',
                                    'completed' => 'Completed'
                                ], ['class' => 'form-control form-select'])->label('Status') ?>
                        </div> -->

                        <!-- Due Date -->
                        <div class="form-group">
                            <?= $form->field($model, 'due_date')
                                ->input('date', ['class' => 'form-control'])
                                ->label('Due Date') ?>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <?= $form->field($model, 'description')
                        ->textarea([
                            'rows' => 4,
                            'placeholder' => 'Enter detailed description of the action item...',
                            'class' => 'form-control'
                        ])
                        ->label('Description') ?>
                </div>

                <!-- File Upload Section ->
                <!- <div class="file-upload-container">
                    <h5 class="mb-3" style="color: #2c3e50; font-weight: 600;">
                        <i class="fas fa-paperclip"></i> File Attachments
                    </h5>
                    
                    <!-- Existing Files Display (for update) -->
                    <?php if (!$model->isNewRecord && $model->attachment_path): ?>
                        <div class="existing-files-container">
                            <div class="existing-files-title">
                                <i class="fas fa-history"></i> Current Attachments
                            </div>
                            <div class="existing-file-list">
                                <?php 
                                $existingFiles = is_array($model->attachment_path) ? $model->attachment_path : [$model->attachment_path];
                                $counter = 1;
                                foreach ($existingFiles as $file): 
                                    if (!empty($file)):
                                ?>
                                <div class="existing-file-item">
                                    <div class="existing-file-info">
                                        <div class="existing-file-icon">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <div class="existing-file-name">
                                            <?= basename($file) ?>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                    $counter++;
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                            <div class="field-hint mt-2">
                                <i class="fas fa-info-circle"></i> These are your current attachments. New files will be added to the list below.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- File Upload Area ->
                    <div class="file-upload-wrapper" id="fileUploadArea">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text">
                            Drag & drop files here or click to browse
                        </div>
                        <div class="upload-hint">
                            Supports: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG, ZIP<br>
                            Max file size: 10MB per file
                        </div>
                        <div class="file-input-wrapper">
                            <button type="button" class="file-upload-button" id="browseButton">
                                <i class="fas fa-folder-open"></i> Select Files
                            </button>
                            <?= $form->field($model, 'attachmentFile[]', [
                                'template' => '{input}{error}',
                                'options' => ['class' => 'mb-0']
                            ])->fileInput([
                                'id' => 'fileInput',
                                'class' => 'form-control',
                                'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip',
                                'multiple' => true
                            ])->label(false) ?>
                        </div>
                    </div>
                    
                    <!-- File List ->
                    <div class="file-list-container" id="fileListContainer" style="display: none;">
                        <div class="file-list-header">
                            <div class="file-list-title">
                                <i class="fas fa-list"></i> Selected Files
                                <span class="file-count" id="fileCount">0</span>
                            </div>
                            <button type="button" class="clear-all-btn" id="clearAllBtn">
                                <i class="fas fa-trash-alt"></i> Clear All
                            </button>
                        </div>
                        <div class="file-list" id="fileList">
                            <!-- File list items will be inserted here -->
                        </div>
                    </div>
                    
                    <!-- Help text ->
                    <div class="field-hint mt-2">
                        <i class="fas fa-info-circle"></i> Optional: Attach supporting documents, images, or related files. You can select multiple files.
                    </div>
                </div> -->

                <!-- Form Actions -->
                <div class="form-actions">
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['index'],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::submitButton(
                        '<i class="fa fa-save"></i> ' . ($model->isNewRecord ? 'Create Action Item' : 'Update Action Item'),
                        ['class' => 'btn btn-submit']
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
// ... (keep all the PHP and CSS code the same until the JavaScript section)
?>

<?php
// JavaScript for file upload functionality with list display - UPDATED VERSION
$js = <<<JS
$(document).ready(function() {
    const fileInput = $('#fileInput');
    const fileListContainer = $('#fileListContainer');
    const fileList = $('#fileList');
    const fileCount = $('#fileCount');
    const browseButton = $('#browseButton');
    const fileUploadArea = $('#fileUploadArea');
    const clearAllBtn = $('#clearAllBtn');
    
    let selectedFiles = [];
    
    // Initialize with any existing files
    updateFileList();
    
    // Trigger file input when browse button is clicked
    browseButton.on('click', function() {
        fileInput.click();
    });
    
    // Handle file selection
    fileInput.on('change', function() {
        handleFileSelection(this.files);
    });
    
    // Handle drag and drop
    fileUploadArea.on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('dragover');
    });
    
    fileUploadArea.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('dragover');
    });
    
    fileUploadArea.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('dragover');
        
        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            fileInput[0].files = files;
            handleFileSelection(files);
        }
    });
    
    // Clear all files
    clearAllBtn.on('click', function() {
        selectedFiles = [];
        fileInput.val('');
        updateFileList();
    });
    
    // Handle file selection
    function handleFileSelection(files) {
        if (files.length === 0) return;
        
        let allValid = true;
        
        // Check each file
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            // Check file size (10MB limit)
            const maxSize = 10 * 1024 * 1024; // 10MB in bytes
            if (file.size > maxSize) {
                alert('File "' + file.name + '" exceeds 10MB limit. Please select a smaller file.');
                allValid = false;
                continue;
            }
            
            // Check for duplicate files
            const isDuplicate = selectedFiles.some(function(existingFile) {
                return existingFile.name === file.name && existingFile.size === file.size;
            });
            
            if (!isDuplicate) {
                selectedFiles.push(file);
            } else {
                alert('File "' + file.name + '" is already in the list.');
            }
        }
        
        // Update the file list
        updateFileList();
    }
    
    // Update file list display
    function updateFileList() {
        fileList.empty();
        
        if (selectedFiles.length > 0) {
            fileListContainer.show();
            fileCount.text(selectedFiles.length);
            
            selectedFiles.forEach(function(file, index) {
                const fileItem = createFileListItem(file, index + 1);
                fileList.append(fileItem);
            });
            
            // Add event delegation for remove buttons
            setupRemoveButtons();
        } else {
            fileListContainer.hide();
            fileCount.text('0');
        }
    }
    
    // Set up remove button event listeners using event delegation
    function setupRemoveButtons() {
        // Use event delegation for remove buttons
        fileList.on('click', '.remove-file-btn', function() {
            const fileIndex = $(this).data('index');
            removeFile(fileIndex);
        });
    }
    
    // Create file list item
    function createFileListItem(file, index) {
        const fileSize = formatFileSize(file.size);
        const fileIcon = getFileIcon(file.name);
        
        return '<div class="file-list-item" data-file-index="' + (index - 1) + '">' +
               '    <div class="file-item-info">' +
               '        <div class="file-number">' + index + '</div>' +
               '        <div class="file-icon">' +
               '            <i class="' + fileIcon + '"></i>' +
               '        </div>' +
               '        <div class="file-details">' +
               '            <div class="file-name">' +
               '                ' + file.name +
               '            </div>' +
               '            <div class="file-size">' + fileSize + '</div>' +
               '        </div>' +
               '    </div>' +
               '    <button type="button" class="remove-file-btn" data-index="' + (index - 1) + '" title="Remove file">' +
               '        <i class="fas fa-times"></i>' +
               '    </button>' +
               '</div>';
    }
    
    // Remove a file
    function removeFile(index) {
        if (index >= 0 && index < selectedFiles.length) {
            selectedFiles.splice(index, 1);
            updateFileList();
            
            // Update the actual file input
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(function(file) {
                dataTransfer.items.add(file);
            });
            fileInput[0].files = dataTransfer.files;
        }
    }
    
    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Get appropriate file icon
    function getFileIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const icons = {
            'pdf': 'fas fa-file-pdf text-danger',
            'doc': 'fas fa-file-word text-primary',
            'docx': 'fas fa-file-word text-primary',
            'xls': 'fas fa-file-excel text-success',
            'xlsx': 'fas fa-file-excel text-success',
            'ppt': 'fas fa-file-powerpoint text-warning',
            'pptx': 'fas fa-file-powerpoint text-warning',
            'jpg': 'fas fa-file-image text-info',
            'jpeg': 'fas fa-file-image text-info',
            'png': 'fas fa-file-image text-info',
            'zip': 'fas fa-file-archive text-secondary',
            'rar': 'fas fa-file-archive text-secondary',
            'txt': 'fas fa-file-alt text-dark',
            'csv': 'fas fa-file-csv text-success'
        };
        
        return icons[ext] || 'fas fa-file text-secondary';
    }
    
    // Show file list when files are selected
    fileInput.on('click', function() {
        // This ensures the file dialog opens
    });
    
    // Display selected files immediately
    $(document).on('change', '#fileInput', function() {
        // This will trigger the handleFileSelection function which updates the list
    });
    
    // Form validation
    $('.action-items-form').on('submit', function(e) {
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
        
        // Allow form to submit normally
        return true;
    });
    
    // Debug: Log when files are selected
    console.log('File upload script loaded');
});
JS;

$this->registerJs($js);
?>