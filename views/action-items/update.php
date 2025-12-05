<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Edit Action Item';
$this->params['breadcrumbs'][] = ['label' => 'Action Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Edit';

// Check if meeting is passed, otherwise try to get it from model
$meeting = $meeting ?? $model->meeting ?? null;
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
    
    /* Additional styles for update view */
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
    
    .btn-reset {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-reset:hover {
        background-color: #e0a800;
        border-color: #d39e00;
        color: #212529;
    }
    
    .btn-view {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-view:hover {
        background-color: #138496;
        border-color: #117a8b;
        color: white;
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
    
    /* Action item info box */
    .item-info {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
        font-size: 0.85rem;
    }
    
    .item-info .title {
        font-weight: 700;
        color: #856404;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .item-info .title i {
        font-size: 0.9rem;
    }
    
    .item-info .content {
        color: #856404;
    }
    
    .item-info .row {
        margin-bottom: 5px;
    }
    
    .item-info .label {
        font-weight: 600;
        display: inline-block;
        min-width: 120px;
    }
    
    /* File upload styles (copied from create.php) */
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
    
    /* Navigation buttons */
    .nav-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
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
        
        .btn-submit, .btn-cancel, .btn-reset, .btn-view {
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
        
        .nav-buttons {
            flex-direction: column;
        }
    }
    
    /* Action item container */
    .action-items-update {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .action-items-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
        margin-bottom: 30px;
    }
    
    .card-body {
        padding: 30px;
    }
</style>

<div class="action-items-update">
    <div class="action-items-card">
        <div class="card-body">
            <!-- Navigation buttons -->
            <div class="nav-buttons">
                <?= Html::a(
                    '<i class="fa fa-arrow-left"></i> Back to Action Items',
                    ['index'],
                    ['class' => 'btn btn-cancel']
                ) ?>
                
                <?php if ($meeting): ?>
                    <?= Html::a(
                        '<i class="fa fa-external-link"></i> View Meeting',
                        ['meetings/view', 'id' => $meeting->id],
                        ['class' => 'btn btn-view']
                    ) ?>
                <?php endif; ?>
                
                <?= Html::a(
                    '<i class="fa fa-eye"></i> View This Item',
                    ['view', 'id' => $model->id],
                    ['class' => 'btn btn-view']
                ) ?>
                
                <?= Html::a(
                    '<i class="fa fa-undo"></i> Reset Form',
                    ['update', 'id' => $model->id],
                    [
                        'class' => 'btn btn-reset',
                        'onclick' => 'return confirm("Are you sure you want to reset all changes?")',
                        'id' => 'reset-btn'
                    ]
                ) ?>
            </div>

            <!-- Title with edit icon -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-edit"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information -->
            <?php if ($meeting): ?>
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
            <?php endif; ?>

            <!-- Action Item Information -->
            <div class="item-info mb-3">
                <div class="title">
                    <i class="fa fa-info-circle"></i>
                    Action Item Information
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-md-4">
                            <span class="label">ID:</span> #<?= $model->id ?>
                        </div>
                        <div class="col-md-4">
                            <span class="label">Created:</span> 
                            <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at) : 'N/A' ?>
                        </div>
                        <div class="col-md-4">
                            <span class="label">Last Updated:</span> 
                            <?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at) : 'N/A' ?>
                        </div>
                    </div>
                    <?php if (isset($model->createdBy) && $model->createdBy): ?>
                        <div class="row">
                            <div class="col-md-6">
                                <span class="label">Created By:</span> <?= Html::encode($model->createdBy->username) ?>
                            </div>
                            <?php if (isset($model->assignedTo) && $model->assignedTo): ?>
                                <div class="col-md-6">
                                    <span class="label">Assigned To:</span> <?= Html::encode($model->assignedTo->username) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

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

            <!-- Hidden field for meeting_id -->
            <?= $form->field($model, 'meeting_id')->hiddenInput()->label(false) ?>

            <!-- Two Column Layout -->
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <!-- Company (read-only for update) -->
                    <div class="form-group">
                        <?= $form->field($model, 'company_id')
                            ->dropDownList(
                                ArrayHelper::map($companies ?? [], 'id', 'name'),
                                [
                                    'prompt' => 'Select Company',
                                    'class' => 'form-control form-select',
                                    'disabled' => true // Company should not be changed on update
                                ]
                            )->label('Company') ?>
                        <div class="field-hint">Company cannot be changed after creation</div>
                    </div>

                    <!-- Meeting (read-only for update) -->
                    <div class="form-group">
                        <?= $form->field($model, 'meeting_id')
                            ->dropDownList(
                                ArrayHelper::map($meetings ?? [], 'id', 'title'),
                                [
                                    'prompt' => 'Select Meeting',
                                    'class' => 'form-control form-select',
                                    'disabled' => true // Meeting should not be changed on update
                                ]
                            )->label('Meeting') ?>
                        <div class="field-hint">Meeting cannot be changed after creation</div>
                    </div>

                    <!-- Assigned User -->
                    <div class="form-group">
                        <?= $form->field($model, 'assigned_to')
                            ->dropDownList(
                                ArrayHelper::map($users ?? [], 'id', 'username'),
                                [
                                    'prompt' => 'Assign to User (optional)',
                                    'class' => 'form-control form-select'
                                ]
                            )->label('Assigned To') ?>
                        <div class="field-hint">Change assignment if needed</div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <!-- Agenda Item -->
                    <div class="form-group">
                        <?= $form->field($model, 'agenda_item_id')
                            ->dropDownList(
                                ArrayHelper::map($agendaItems ?? [], 'id', 'title'),
                                [
                                    'prompt' => 'Select Agenda Item (optional)',
                                    'class' => 'form-control form-select'
                                ]
                            )->label('Agenda Item') ?>
                        <div class="field-hint">Select agenda item this relates to</div>
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <?= $form->field($model, 'status')
                            ->dropDownList([
                                'pending' => 'Pending',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed'
                            ], ['class' => 'form-control form-select'])->label('Status') ?>
                        <div class="field-hint">Update the current status</div>
                    </div>

                    <!-- Due Date -->
                    <div class="form-group">
                        <?= $form->field($model, 'due_date')
                            ->input('date', ['class' => 'form-control'])
                            ->label('Due Date') ?>
                        <div class="field-hint">Update the due date if needed</div>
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
                <div class="field-hint">Update the description as needed</div>
            </div>

            <!-- File Upload Section -->
            <div class="file-upload-container">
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
                                <a href="<?= Yii::$app->urlManager->createUrl(['action-items/download', 'id' => $model->id, 'file' => basename($file)]) ?>" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            <?php 
                                $counter++;
                                endif;
                            endforeach; 
                            ?>
                        </div>
                        <div class="field-hint mt-2">
                            <i class="fas fa-info-circle"></i> These are your current attachments. New files will be added below.
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- File Upload Area -->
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
                
                <!-- File List -->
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
                
                <!-- Help text -->
                <div class="field-hint mt-2">
                    <i class="fas fa-info-circle"></i> Optional: Add new attachments. Existing files will be preserved.
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <?php if ($meeting): ?>
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['meetings/view', 'id' => $meeting->id],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                <?php else: ?>
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['view', 'id' => $model->id],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                <?php endif; ?>
                
                <?= Html::submitButton(
                    '<i class="fa fa-save"></i> Update Action Item',
                    ['class' => 'btn btn-submit']
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// JavaScript for file upload functionality with list display
$js = <<<JS
$(document).ready(function() {
    const fileInput = $('#fileInput');
    const fileListContainer = $('#fileListContainer');
    const fileList = $('#fileList');
    const fileCount = $('#fileCount');
    const browseButton = $('#browseButton');
    const fileUploadArea = $('#fileUploadArea');
    const clearAllBtn = $('#clearAllBtn');
    const resetBtn = $('#reset-btn');
    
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
    
    // Reset form confirmation
    resetBtn.on('click', function(e) {
        if (!confirm('Are you sure you want to reset all changes? All unsaved changes will be lost.')) {
            e.preventDefault();
            return false;
        }
        return true;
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
    
    // Form validation
    $('.action-items-form').on('submit', function(e) {
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
        
        // Allow form to submit normally
        return true;
    });
    
    // Unsaved changes warning
    let formChanged = false;
    $('form.action-items-form').find('input, textarea, select').on('change keyup', function() {
        formChanged = true;
    });
    
    $(window).on('beforeunload', function() {
        if (formChanged) {
            return 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
    
    $('form.action-items-form').on('submit', function() {
        formChanged = false;
    });
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">