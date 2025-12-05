<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Minutes */
/* @var $meeting app\models\Meetings */
/* @var $users app\models\Users[] */

$this->title = 'Edit Minutes for: ' . $model->meeting->title;
?>

<div class="minutes-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data', 'class' => 'minutes-form-container'],
        'fieldConfig' => [
            'template' => "{label}\n<div class=\"col-md-9\">{input}\n{hint}\n{error}</div>",
            'labelOptions' => ['class' => 'col-md-3 control-label'],
            'options' => ['class' => 'form-group row']
        ]
    ]); ?>

    <div class="form-card">
        <div class="form-header">
            <h3><i class="fas fa-edit"></i> <?= Html::encode($this->title) ?></h3>
            <p class="text-muted">Update all meeting minutes details below</p>
        </div>

        <div class="form-body">
            <!-- Meeting Selection (Editable) -->
            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'meeting_id')->dropDownList(
                        ArrayHelper::map(\app\models\Meetings::find()
                            ->where(['company_id' => Yii::$app->user->identity->company_id])
                            ->orderBy(['start_time' => SORT_DESC])
                            ->all(), 'id', function($meeting) {
                                return $meeting->title . ' (' . Yii::$app->formatter->asDate($meeting->start_time, 'short') . ')';
                            }),
                        [
                            'class' => 'form-control select2-style',
                            'prompt' => 'Select Meeting',
                            'id' => 'meeting-select'
                        ]
                    )->label('<i class="fas fa-calendar mr-2"></i> Meeting') ?>
                </div>
            </div>

            <!-- Content (Editable) -->
            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'content', [
                        'template' => "{label}\n<div class=\"col-md-12\">{input}\n{hint}\n{error}</div>",
                        'labelOptions' => ['class' => 'col-md-12 control-label pl-0']
                    ])->textarea([
                        'rows' => 12,
                        'class' => 'form-control content-textarea',
                        'placeholder' => 'Enter the detailed minutes content here...'
                    ])->label('<i class="fas fa-align-left mr-2"></i> Minutes Content') ?>
                </div>
            </div>

            <!-- Status and Approver (Editable) -->
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList([
                        'draft' => 'Draft',
                        'pending_review' => 'Pending Review',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected'
                    ], [
                        'class' => 'form-control select2-style',
                        'prompt' => 'Select Status',
                        'id' => 'status-select'
                    ])->label('<i class="fas fa-info-circle mr-2"></i> Status') ?>
                </div>
                
                <div class="col-md-6" id="approved-by-section" style="display: <?= $model->status == 'approved' ? 'block' : 'none' ?>;">
                    <?= $form->field($model, 'approved_by')->dropDownList(
                        ArrayHelper::map($users, 'id', 'username'),
                        [
                            'class' => 'form-control select2-style',
                            'prompt' => 'Select Approver'
                        ]
                    )->label('<i class="fas fa-user-check mr-2"></i> Approved By') ?>
                </div>
            </div>

            <!-- File Upload Section -->
            <div class="row">
                <div class="col-md-12">
                    <div class="file-upload-section">
                        <div class="upload-header">
                            <h5><i class="fas fa-cloud-upload-alt"></i> Document Management</h5>
                            <p class="text-muted">Upload or update supporting documents for these minutes</p>
                        </div>
                        
                        <div class="upload-container">
                            <?= $form->field($model, 'documentFile', [
                                'template' => "{label}\n<div class=\"col-md-12\"><div class=\"file-input-wrapper\">{input}\n{hint}\n{error}</div></div>",
                                'labelOptions' => ['class' => 'col-md-12 control-label pl-0 upload-label']
                            ])->fileInput([
                                'class' => 'form-control-file',
                                'id' => 'documentFileInput'
                            ])->label('<i class="fas fa-cloud-upload-alt"></i> Choose New Document File') ?>
                            
                            <div class="file-info mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Upload a new file to replace the current one. Supported formats: PDF, DOC, DOCX, TXT. Max size: 10MB
                                </small>
                            </div>
                            
                            <div class="upload-preview mt-3" id="filePreview">
                                <?php if (!empty($model->file_path)): ?>
                                    <div class="existing-file alert alert-info d-flex align-items-center">
                                        <?php 
                                        $fileExt = pathinfo($model->file_path, PATHINFO_EXTENSION);
                                        $iconClass = 'fas fa-file';
                                        if (in_array(strtolower($fileExt), ['pdf'])) {
                                            $iconClass = 'fas fa-file-pdf text-danger';
                                        } elseif (in_array(strtolower($fileExt), ['doc', 'docx'])) {
                                            $iconClass = 'fas fa-file-word text-primary';
                                        } elseif (in_array(strtolower($fileExt), ['txt'])) {
                                            $iconClass = 'fas fa-file-alt text-secondary';
                                        } elseif (in_array(strtolower($fileExt), ['jpg', 'jpeg', 'png', 'gif'])) {
                                            $iconClass = 'fas fa-file-image text-success';
                                        }
                                        ?>
                                        <i class="<?= $iconClass ?> mr-2" style="font-size: 1.5rem;"></i>
                                        <div class="flex-grow-1">
                                            <strong>Current File:</strong>
                                            <?php 
                                            $fileUrl = Yii::getAlias('@web/' . $model->file_path);
                                            $absolutePath = Yii::getAlias('@webroot/' . $model->file_path);
                                            $fileExists = file_exists($absolutePath);
                                            ?>
                                            <?php if ($fileExists): ?>
                                                <?= Html::a(basename($model->file_path), $fileUrl, [
                                                    'target' => '_blank',
                                                    'class' => 'file-link'
                                                ]) ?>
                                                <br>
                                                <small class="text-success">
                                                    <i class="fas fa-check-circle"></i> Uploaded: <?= date('Y-m-d H:i', filemtime($absolutePath)) ?>
                                                </small>
                                            <?php else: ?>
                                                <span class="text-danger">
                                                    <?= basename($model->file_path) ?>
                                                    <br>
                                                    <small><i class="fas fa-exclamation-triangle"></i> File not found</small>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="file-actions">
                                            <?php if ($fileExists): ?>
                                                <a href="<?= $fileUrl ?>" 
                                                   target="_blank" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= $fileUrl ?>" 
                                                   download 
                                                   class="btn btn-sm btn-outline-success" 
                                                   title="Download">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <div class="form-check form-check-inline ml-2">
                                                    <input class="form-check-input" 
                                                           type="checkbox" 
                                                           name="removeFile" 
                                                           value="1" 
                                                           id="removeFileCheckbox">
                                                    <label class="form-check-label text-danger" for="removeFileCheckbox" title="Remove File">
                                                        <i class="fas fa-trash"></i> Remove
                                                    </label>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="no-file alert alert-light">
                                        <i class="fas fa-file-import"></i> No file uploaded yet
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metadata Information (Read-only) -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="metadata-section">
                        <h6><i class="fas fa-info-circle"></i> System Information</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12 control-label pl-0">Created By</label>
                                    <div class="col-md-12">
                                        <input type="text" 
                                               class="form-control" 
                                               value="<?= $model->createdBy ? Html::encode($model->createdBy->username) : 'System' ?>" 
                                               readonly
                                               style="background-color: #f8f9fa;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12 control-label pl-0">Created At</label>
                                    <div class="col-md-12">
                                        <input type="text" 
                                               class="form-control" 
                                               value="<?= Yii::$app->formatter->asDatetime($model->created_at) ?>" 
                                               readonly
                                               style="background-color: #f8f9fa;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12 control-label pl-0">Updated At</label>
                                    <div class="col-md-12">
                                        <input type="text" 
                                               class="form-control" 
                                               value="<?= Yii::$app->formatter->asDatetime($model->updated_at) ?>" 
                                               readonly
                                               style="background-color: #f8f9fa;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-12 control-label pl-0">Meeting</label>
                                    <div class="col-md-12">
                                        <input type="text" 
                                               class="form-control" 
                                               value="<?= $model->meeting ? Html::encode($model->meeting->title) : 'Unknown' ?>" 
                                               readonly
                                               style="background-color: #f8f9fa;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-12 control-label pl-0">Company</label>
                                    <div class="col-md-12">
                                        <input type="text" 
                                               class="form-control" 
                                               value="<?= $model->meeting && $model->meeting->company ? Html::encode($model->meeting->company->name) : 'Unknown' ?>" 
                                               readonly
                                               style="background-color: #f8f9fa;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="form-actions">
                        <?= Html::submitButton('<i class="fas fa-save"></i> Save Changes', [
                            'class' => 'btn btn-primary btn-lg btn-save'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['meetings/view', 'id' => $model->meeting_id], [
                            'class' => 'btn btn-outline-secondary btn-lg'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-eye"></i> View', ['view', 'id' => $model->id], [
                            'class' => 'btn btn-outline-info btn-lg'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-print"></i> Print', ['print', 'id' => $model->id], [
                            'class' => 'btn btn-outline-warning btn-lg',
                            'target' => '_blank'
                        ]) ?>
                        
                        <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-outline-danger btn-lg',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete these minutes?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$css = <<<CSS
.minutes-form-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.form-card {
    background: linear-gradient(135deg, #f8fafc 0%, #e3f2fd 100%);
    border: 1px solid #e3e8f0;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0, 123, 255, 0.08);
    overflow: hidden;
    margin-bottom: 30px;
}

.form-header {
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
    color: white;
    padding: 25px 30px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.form-header h3 {
    margin: 0;
    font-weight: 600;
    font-size: 1.8rem;
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-header h3 i {
    font-size: 1.6rem;
}

.form-header p {
    margin: 8px 0 0 0;
    opacity: 0.9;
    font-size: 0.95rem;
}

.form-body {
    padding: 30px;
    background: white;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.form-group label i {
    width: 20px;
    text-align: center;
}

.form-control {
    border: 2px solid #e3e8f0;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8fafc;
}

.form-control:focus {
    border-color: #1a73e8;
    box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    background: white;
}

.form-control[readonly] {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.content-textarea {
    min-height: 250px;
    resize: vertical;
    font-family: 'Segoe UI', 'Roboto', sans-serif;
    line-height: 1.6;
}

.select2-style {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px 12px;
    padding-right: 40px;
}

.file-upload-section {
    background: linear-gradient(135deg, #f0f7ff 0%, #e8f4ff 100%);
    border: 2px dashed #c2dcff;
    border-radius: 10px;
    padding: 25px;
    margin-top: 15px;
}

.upload-header {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #d1e3ff;
}

.upload-header h5 {
    color: #1a73e8;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.upload-container {
    position: relative;
}

.file-input-wrapper {
    position: relative;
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
    display: inline-block;
    padding: 15px 25px;
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
    color: white;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    text-align: center;
    border: none;
    margin-bottom: 15px;
}

.upload-label:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(26, 115, 232, 0.3);
}

.upload-label i {
    margin-right: 8px;
}

.file-info {
    color: #6c757d;
    font-size: 0.9rem;
}

.upload-preview {
    min-height: 80px;
}

.existing-file {
    background: linear-gradient(135deg, #e8f4ff 0%, #d1e8ff 100%);
    border: 1px solid #c2dcff;
    border-radius: 8px;
    padding: 15px;
    margin: 0;
}

.existing-file .text-success {
    color: #28a745 !important;
}

.existing-file .text-danger {
    color: #dc3545 !important;
}

.file-link {
    color: #1a73e8;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
}

.file-link:hover {
    color: #0d47a1;
    text-decoration: underline;
}

.file-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.file-actions .btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
}

.form-check-inline .form-check-input {
    margin-right: 5px;
}

.form-check-label.text-danger {
    color: #dc3545 !important;
    cursor: pointer;
}

.no-file {
    background: #f8f9fa;
    border: 1px dashed #dee2e6;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    color: #6c757d;
}

.no-file i {
    font-size: 1.5rem;
    margin-right: 10px;
}

.metadata-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    border: 1px solid #e3e8f0;
}

.metadata-section h6 {
    color: #495057;
    font-weight: 600;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    padding-top: 25px;
    border-top: 1px solid #e3e8f0;
    margin-top: 20px;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-width: 120px;
    justify-content: center;
}

.btn-primary {
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1669d6 0%, #0b3d8c 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(26, 115, 232, 0.25);
}

.btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
    border-color: #6c757d;
}

.btn-outline-info {
    border: 2px solid #17a2b8;
    color: #17a2b8;
}

.btn-outline-info:hover {
    background: #17a2b8;
    color: white;
    border-color: #17a2b8;
}

.btn-outline-danger {
    border: 2px solid #dc3545;
    color: #dc3545;
}

.btn-outline-danger:hover {
    background: #dc3545;
    color: white;
    border-color: #dc3545;
}

.btn-outline-warning {
    border: 2px solid #ffc107;
    color: #ffc107;
}

.btn-outline-warning:hover {
    background: #ffc107;
    color: #000;
    border-color: #ffc107;
}

@media (max-width: 768px) {
    .form-header {
        padding: 20px;
    }
    
    .form-body {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
    
    .form-group label {
        padding-left: 0 !important;
    }
    
    .metadata-section .row > div {
        margin-bottom: 15px;
    }
}
CSS;

$this->registerCss($css);

$js = <<<JS
$(document).ready(function() {
    // File input change event
    $('#documentFileInput').change(function(e) {
        var fileName = e.target.files[0]?.name || 'No file selected';
        var fileSize = e.target.files[0]?.size || 0;
        var fileSizeMB = (fileSize / (1024 * 1024)).toFixed(2);
        
        $('#filePreview').html(`
            <div class="alert alert-success d-flex align-items-center">
                <i class="fas fa-file-upload mr-3" style="font-size: 1.5rem;"></i>
                <div class="flex-grow-1">
                    <strong>New file ready for upload:</strong> \${fileName}
                    <br>
                    <small>Size: \${fileSizeMB} MB</small>
                    <div class="mt-1">
                        <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> This will replace the current file</small>
                    </div>
                </div>
                <span class="badge badge-warning">Replace</span>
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
    
    // Warn about file removal
    $('#removeFileCheckbox').change(function() {
        if ($(this).is(':checked')) {
            if (!confirm('Are you sure you want to remove this file? This action cannot be undone.')) {
                $(this).prop('checked', false);
            }
        }
    });
    
    // Add some interactivity to the form
    $('.form-control').focus(function() {
        $(this).parent().addClass('focused');
    }).blur(function() {
        $(this).parent().removeClass('focused');
    });
    
    // Form validation styling
    $('form').on('afterValidateAttribute', function(event, attribute, messages) {
        var input = $('#' + attribute.id);
        if (messages.length > 0) {
            input.addClass('is-invalid').removeClass('is-valid');
            input.closest('.form-group').find('.invalid-feedback').remove();
            input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
        } else {
            input.addClass('is-valid').removeClass('is-invalid');
        }
    });
    
    // Confirm before leaving if there are unsaved changes
    let formChanged = false;
    $('form').find('input, textarea, select').on('change input', function() {
        formChanged = true;
    });
    
    $('form').submit(function() {
        formChanged = false;
    });
    
    $(window).on('beforeunload', function() {
        if (formChanged) {
            return 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
});
JS;

$this->registerJs($js);
?>