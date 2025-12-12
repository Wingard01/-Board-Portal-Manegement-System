<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Edit Minutes for: ' . $model->meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
$this->params['breadcrumbs'][] = ['label' => $model->meeting->title, 'url' => ['meetings/view', 'id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = 'Edit Minutes';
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
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
        text-decoration: none;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    .btn-print {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-print:hover {
        background-color: #138496;
        border-color: #138496;
        color: white;
        text-decoration: none;
    }
    
    .btn-delete {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-delete:hover {
        background-color: #bd2130;
        border-color: #bd2130;
        color: white;
        text-decoration: none;
    }
    
    /* File upload specific */
    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    
    .form-control-file {
        position: absolute;
        width: 0.1px;
        height: 0.1px;
        opacity: 0;
        overflow: hidden;
        z-index: -1;
    }
    
    .upload-label {
        display: block;
        padding: 8px 15px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        cursor: pointer;
        text-align: center;
        font-size: 0.9rem;
        margin-bottom: 5px;
        color: #495057;
        text-decoration: none;
    }
    
    .upload-label:hover {
        background-color: #e9ecef;
        text-decoration: none;
        color: #495057;
    }
    
    .no-file {
        padding: 10px;
        background-color: #f8f9fa;
        border: 1px dashed #dee2e6;
        border-radius: 4px;
        text-align: center;
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    /* File preview styling */
    .existing-file {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 10px;
        margin-top: 10px;
    }
    
    .file-details {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .file-icon {
        font-size: 1.2rem;
    }
    
    .file-icon.pdf { color: #dc3545; }
    .file-icon.word { color: #1a73e8; }
    .file-icon.excel { color: #28a745; }
    .file-icon.ppt { color: #ff6b35; }
    .file-icon.txt { color: #6c757d; }
    .file-icon.default { color: #6c757d; }
    
    .file-info {
        flex: 1;
        min-width: 200px;
    }
    
    .file-name {
        font-weight: 600;
        color: #212529;
        font-size: 0.9rem;
        margin-bottom: 2px;
    }
    
    .file-path {
        font-size: 0.8rem;
        color: #6c757d;
        word-break: break-all;
    }
    
    .file-actions {
        display: flex;
        gap: 6px;
    }
    
    .btn-file-action {
        padding: 4px 10px;
        font-size: 0.8rem;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        background: white;
        color: #495057;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
    }
    
    .btn-file-action:hover {
        background: #f8f9fa;
        color: #212529;
        text-decoration: none;
    }
    
    .btn-view { border-color: #1a73e8; color: #1a73e8; }
    .btn-view:hover { background: #1a73e8; color: white; }
    
    .btn-download { border-color: #28a745; color: #28a745; }
    .btn-download:hover { background: #28a745; color: white; }
    
    .btn-remove { border-color: #dc3545; color: #dc3545; }
    .btn-remove:hover { background: #dc3545; color: white; }
    
    /* Metadata section */
    .metadata-section {
        margin-top: 20px;
    }
    
    .metadata-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 10px;
    }
    
    .metadata-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .metadata-label {
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 600;
    }
    
    .metadata-value {
        font-size: 0.9rem;
        color: #212529;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 6px 10px;
    }
</style>

<div class="minutes-edit">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with edit icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-edit"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <?php $form = ActiveForm::begin([
                    'options' => ['enctype' => 'multipart/form-data'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <!-- Content Textarea -->
                <div class="form-group">
                    <?= $form->field($model, 'content')
                        ->textarea([
                            'rows' => 6,
                            'class' => 'form-control',
                            'placeholder' => 'Enter the detailed minutes content here...',
                            'required' => true
                        ])
                        ->label('Content') ?>
                    <div class="field-hint">Enter detailed minutes of the meeting</div>
                </div>

                <!-- Status and Approved By -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <?= $form->field($model, 'status')->dropDownList([
                                'draft' => 'Draft',
                                'pending_review' => 'Pending Review',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected'
                            ], [
                                'class' => 'form-control form-select',
                                'prompt' => 'Select Status',
                                'id' => 'status-select'
                            ])->label('Status') ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6" id="approved-by-section" style="display: <?= $model->status == 'approved' ? 'block' : 'none'; ?>;">
                        <div class="form-group">
                            <?= $form->field($model, 'approved_by')->dropDownList(
                                ArrayHelper::map($users, 'id', 'username'),
                                [
                                    'class' => 'form-control form-select',
                                    'prompt' => 'Select Approver'
                                ]
                            )->label('Approved By') ?>
                        </div>
                    </div>
                </div>

                <!-- Document Upload -->
                <div class="form-group">
                    <label>Document Upload</label>
                    <div class="file-input-wrapper">
                        <?= $form->field($model, 'documentFile')
                            ->fileInput(['class' => 'form-control-file', 'id' => 'documentFileInput'])
                            ->label('<i class="fa fa-cloud-upload-alt"></i> Choose New Document File', ['class' => 'upload-label']) ?>
                    </div>
                    <div class="field-hint">Upload a new file to replace the current one. Supported formats: PDF, DOC, DOCX, TXT. Max size: 10MB</div>
                    
                    <div class="upload-preview mt-2" id="filePreview">
                        <?php if (isset($model->file_path) && !empty($model->file_path)): ?>
                            <div class="existing-file">
                                <div class="file-details">
                                    <?php 
                                    $fileExt = pathinfo($model->file_path, PATHINFO_EXTENSION);
                                    $iconClass = 'fa fa-file default';
                                    if (in_array(strtolower($fileExt), ['pdf'])) {
                                        $iconClass = 'fa fa-file-pdf pdf';
                                    } elseif (in_array(strtolower($fileExt), ['doc', 'docx'])) {
                                        $iconClass = 'fa fa-file-word word';
                                    } elseif (in_array(strtolower($fileExt), ['txt'])) {
                                        $iconClass = 'fa fa-file-alt txt';
                                    }
                                    ?>
                                    
                                    <div class="file-icon <?= str_replace('fa fa-file-', '', $iconClass) ?>">
                                        <i class="<?= $iconClass ?>"></i>
                                    </div>
                                    
                                    <div class="file-info">
                                        <div class="file-name">
                                            <?= basename($model->file_path) ?>
                                        </div>
                                        <div class="file-path">
                                            <?= $model->file_path ?>
                                        </div>
                                    </div>
                                    
                                    <div class="file-actions">
                                        <?php 
                                        $fullPath = Yii::getAlias('@webroot/' . $model->file_path);
                                        if (file_exists($fullPath)): 
                                            $fileUrl = Yii::$app->urlManager->baseUrl . '/' . $model->file_path;
                                        ?>
                                            <a href="<?= $fileUrl ?>" 
                                               target="_blank" 
                                               class="btn-file-action btn-view"
                                               title="View Document">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                            <a href="<?= $fileUrl ?>" 
                                               download 
                                               class="btn-file-action btn-download"
                                               title="Download Document">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                            <button type="button" 
                                                    class="btn-file-action btn-remove remove-file-btn" 
                                                    title="Remove File"
                                                    data-id="<?= $model->id ?>">
                                                <i class="fa fa-times"></i> Remove
                                            </button>
                                        <?php else: ?>
                                            <span class="text-danger" style="font-size: 0.8rem;">
                                                <i class="fa fa-exclamation-triangle"></i> File not found
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="no-file">
                                <i class="fa fa-file-import"></i> No file uploaded yet
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Metadata Information -->
                <div class="metadata-section">
                    <label>Additional Information</label>
                    <div class="metadata-grid">
                        <div class="metadata-item">
                            <div class="metadata-label">Created By</div>
                            <div class="metadata-value">
                                <?= $model->createdBy ? Html::encode($model->createdBy->username) : 'System' ?>
                            </div>
                        </div>
                        
                        <div class="metadata-item">
                            <div class="metadata-label">Created At</div>
                            <div class="metadata-value">
                                <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                            </div>
                        </div>
                        
                        <div class="metadata-item">
                            <div class="metadata-label">Updated At</div>
                            <div class="metadata-value">
                                <?= Yii::$app->formatter->asDatetime($model->updated_at) ?>
                            </div>
                        </div>
                        
                        <div class="metadata-item">
                            <div class="metadata-label">Current Approver</div>
                            <div class="metadata-value">
                                <?= $model->approvedBy ? Html::encode($model->approvedBy->username) : 'Not approved yet' ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <?= Html::submitButton(
                        '<i class="fa fa-save"></i> Update Minutes', 
                        ['class' => 'btn-submit']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel', 
                        ['meetings/view', 'id' => $model->meeting_id], 
                        ['class' => 'btn-cancel']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-print"></i> Print', 
                        ['minutes/print', 'id' => $model->id], 
                        ['class' => 'btn-print', 'target' => '_blank']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-trash"></i> Delete', 
                        ['delete', 'id' => $model->id], 
                        [
                            'class' => 'btn-delete',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete these minutes?',
                                'method' => 'post',
                            ],
                        ]
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // File input change event
    $('#documentFileInput').change(function(e) {
        var fileName = e.target.files[0]?.name || 'No file selected';
        var fileSize = e.target.files[0]?.size || 0;
        var fileSizeMB = (fileSize / (1024 * 1024)).toFixed(2);
        
        $('#filePreview').html(`
            <div class="alert alert-light d-flex align-items-center p-2">
                <i class="fa fa-file-upload mr-2"></i>
                <div class="flex-grow-1">
                    <strong>New file ready for upload:</strong> \${fileName}
                    <br>
                    <small>Size: \${fileSizeMB} MB</small>
                    <div class="mt-1">
                        <small class="text-warning"><i class="fa fa-exclamation-triangle"></i> This will replace the current file</small>
                    </div>
                </div>
                <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">Replace</span>
            </div>
        `);
    });
    
    // Show/hide approved_by field based on status
    $('#status-select').change(function() {
        if ($(this).val() === 'approved') {
            $('#approved-by-section').slideDown(300);
        } else {
            $('#approved-by-section').slideUp(300);
        }
    });
    
    // Remove file button handler
    $('.remove-file-btn').click(function(e) {
        e.preventDefault();
        var minuteId = $(this).data('id');
        if (confirm('Are you sure you want to remove this file? This will delete the file from the server.')) {
            $.ajax({
                url: 'remove-file',
                type: 'POST',
                data: {id: minuteId},
                success: function(response) {
                    if (response.success) {
                        $('#filePreview').html(`
                            <div class="no-file">
                                <i class="fa fa-file-import"></i> No file uploaded yet
                            </div>
                        `);
                        // Add a hidden input to indicate file removal
                        $('#filePreview').append('<input type="hidden" name="Minutes[removeFile]" value="1">');
                    } else {
                        alert('Error removing file: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error removing file. Please try again.');
                }
            });
        }
    });
    
    // Auto-expand textarea as user types
    $('textarea').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    }).trigger('input');
});
JS
);
?>