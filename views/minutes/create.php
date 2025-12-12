<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Minutes */
/* @var $form yii\widgets\ActiveForm */
/* @var $users app\models\Users[] */

$this->title = 'Create Minutes for: ' . $meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['meetings/view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = 'Create Minutes';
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
    
    /* Status badge for Approved By section */
    .approved-section {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        margin-top: 10px;
    }
    
    .approved-section-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #28a745;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .approved-section-hint {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 5px;
        font-style: italic;
    }
    
    /* Conditional display for Approved By */
    .approved-by-container {
        display: <?= ($model->status == 'approved') ? 'block' : 'none'; ?>;
        transition: all 0.3s ease;
        overflow: hidden;
        max-height: <?= ($model->status == 'approved') ? '200px' : '0'; ?>;
        opacity: <?= ($model->status == 'approved') ? '1' : '0'; ?>;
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
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit, .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="minutes-create">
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
                            <label>Company</label>
                            <div class="value"><?= $meeting->company ? Html::encode($meeting->company->name) : 'Unknown Company' ?></div>
                        </div>
                    </div>
                    <?php if ($meeting->start_time): ?>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Meeting Time</label>
                            <div class="value">
                                <?= Yii::$app->formatter->asDate($meeting->start_time) . ' ' . Yii::$app->formatter->asTime($meeting->start_time, 'short') ?>
                                <?= $meeting->end_time ? ' - ' . Yii::$app->formatter->asTime($meeting->end_time, 'short') : '' ?>
                            </div>
                        </div>
                        <?php if ($meeting->location): ?>
                        <div class="col-md-6">
                            <label>Location</label>
                            <div class="value"><?= Html::encode($meeting->location) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <?php $form = ActiveForm::begin([
                    'options' => ['enctype' => 'multipart/form-data'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

               <!-- Hidden field for meeting_id with red error styling -->
<?= $form->field($model, 'meeting_id')
    ->hiddenInput(['value' => $meeting->id])
    ->label(false)
    ->error(['style' => 'color:red;font-weight:bold;margin-top:-10px;']) ?>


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
                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            < ?= $form->field($model, 'status')->dropDownList([
                                'draft' => 'Draft',
                                'pending_review' => 'Pending Review',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected'
                            ], [
                                'class' => 'form-control form-select',
                                'prompt' => 'Select Status',
                                'id' => 'status-select'
                            ])->label('Status') ?>
                            <div class="field-hint">Set the current status of these minutes</div>
                        </div>
                    </div> -->
                    
                    <div class="col-md-6" id="approved-by-section" style="display: <?= $model->status == 'approved' ? 'block' : 'none'; ?>;">
                        <div class="form-group">
                            <?php
                            // Prepare users dropdown with company filtering
                            $usersDropdown = [];
                            $companyName = $meeting->company ? $meeting->company->name : 'Current Company';
                            
                            if (isset($users) && !empty($users)) {
                                foreach ($users as $user) {
                                    $userDisplay = Html::encode($user->username);
                                    if (isset($user->email) && !empty($user->email)) {
                                        $userDisplay .= ' (' . Html::encode($user->email) . ')';
                                    }
                                    $usersDropdown[$user->id] = $userDisplay;
                                }
                            } else {
                                // If no users passed, get current user
                                $currentUser = Yii::$app->user->identity;
                                $usersDropdown[$currentUser->id] = Html::encode($currentUser->username) . ' (Current User)';
                            }
                            ?>
                            
                            <?= $form->field($model, 'approved_by')->dropDownList(
                                $usersDropdown,
                                [
                                    'class' => 'form-control form-select',
                                    'prompt' => 'Select Approver'
                                ]
                            )->label('Approved By') ?>
                            
                            <div class="approved-section-hint">
                                <i class="fa fa-building"></i> Only <?= Html::encode($companyName) ?> users shown
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document Upload -->
                <div class="form-group">
                    <label>Document Upload</label>
                    <div class="file-input-wrapper">
                        <?= $form->field($model, 'documentFile')
                            ->fileInput(['class' => 'form-control-file', 'id' => 'documentFileInput'])
                            ->label('<i class="fa fa-cloud-upload-alt"></i> Choose Document File', ['class' => 'upload-label']) ?>
                    </div>
                    <div class="field-hint">Upload supporting document. Supported formats: PDF, DOC, DOCX, TXT. Max size: 10MB</div>
                    
                    <div class="upload-preview mt-2" id="filePreview">
                        <div class="no-file">
                            <i class="fa fa-file-import"></i> No file selected
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['meetings/view', 'id' => $meeting->id],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::submitButton(
                        '<i class="fa fa-save"></i> Create Minutes',
                        ['class' => 'btn btn-submit']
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
                    <strong>File ready for upload:</strong> \${fileName}
                    <br>
                    <small>Size: \${fileSizeMB} MB</small>
                </div>
                <span class="badge bg-success text-white" style="font-size: 0.7rem;">Ready</span>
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
    
    // Auto-expand textarea as user types
    $('textarea').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    }).trigger('input');
    
    // Form validation
    $('form').on('submit', function() {
        const content = $('#minutes-content').val().trim();
        
        if (!content) {
            alert('Please enter minutes content.');
            return false;
        }
        
        // Check file size before submit
        const fileInput = $('#documentFileInput')[0];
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
});
JS
);
?>