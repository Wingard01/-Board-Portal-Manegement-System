<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Meetings;
use app\models\AgendaItems;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $form yii\widgets\ActiveForm */
/* @var $companyList array */
/* @var $usersList array */

$this->registerCss("
    .help-block {
        color: red;
        font-weight: 500;
        margin-top: 2px;
    }
    .form-section {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
    }
    .form-section h5 {
        margin-top: 0;
        margin-bottom: 15px;
        color: #495057;
        font-weight: 600;
    }
    .form-control:not(textarea),
    .form-select { 
        height: 32px !important; 
        padding: 4px 8px !important; 
        font-size: 0.9rem; 
    }
    textarea.form-control { 
        min-height: 100px !important; 
    }
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    .btn-outline-primary {
        background-color: #fff;
        border: 2px solid #1a73e8;
        color: #1a73e8;
        font-weight: 600;
    }
    .btn-outline-primary:hover {
        background-color: #1a73e8;
        color: #fff;
    }
    .btn-outline-secondary {
        background-color: #fff;
        border: 2px solid #6c757d;
        color: #6c757d;
        font-weight: 600;
    }
    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: #fff;
    }
");

// Determine company context
$user = Yii::$app->user->identity;
$companyId = $user->role === 'superadmin' ? ($model->company_id ?? null) : $user->company_id;

// Load meetings and agenda items based on company
$meetingsList = [];
$agendaItemsList = [];

if (!$model->isNewRecord && $companyId) {
    $meetingsList = ArrayHelper::map(
        Meetings::find()->where(['company_id' => $companyId])->all(),
        'id',
        'title'
    );
}

if (!$model->isNewRecord && $model->meeting_id) {
    $agendaItemsList = ArrayHelper::map(
        AgendaItems::find()->where(['meeting_id' => $model->meeting_id])->all(),
        'id',
        'title'
    );
}

// JS URLs
$this->registerJs("
var getMeetingsUrl = '" . Url::to(['documents/get-meetings']) . "';
var getAgendaItemsUrl = '" . Url::to(['documents/get-agenda-items']) . "';

// When company changes (only for super admin)
$('#documents-company_id').change(function() {
    var companyId = $(this).val();

    $('#documents-meeting_id').html('<option value=\"\">Select Meeting (optional)</option>');
    $('#documents-agenda_item_id').html('<option value=\"\">Select Agenda Item (optional)</option>');

    if (companyId) {
        $.ajax({
            url: getMeetingsUrl,
            type: 'GET',
            data: {company_id: companyId},
            dataType: 'json',
            success: function(data) {
                var options = '<option value=\"\">Select Meeting (optional)</option>';
                $.each(data, function(index, meeting) {
                    options += '<option value=\"' + meeting.id + '\">' + meeting.title + '</option>';
                });
                $('#documents-meeting_id').html(options);
            },
            error: function() {
                alert('Error loading meetings');
            }
        });
    }
});

// When meeting changes, load agenda items
$('#documents-meeting_id').change(function() {
    var meetingId = $(this).val();

    $('#documents-agenda_item_id').html('<option value=\"\">Select Agenda Item (optional)</option>');

    if (meetingId) {
        $.ajax({
            url: getAgendaItemsUrl,
            type: 'GET',
            data: {meeting_id: meetingId},
            dataType: 'json',
            success: function(data) {
                var options = '<option value=\"\">Select Agenda Item (optional)</option>';
                $.each(data, function(index, item) {
                    options += '<option value=\"' + item.id + '\">' + item.title + '</option>';
                });
                $('#documents-agenda_item_id').html(options);
            },
            error: function() {
                alert('Error loading agenda items');
            }
        });
    }
});
");
?>

<div class="document-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <!-- Basic Information Section -->
    <div class="form-section">
        <h5><i class="fas fa-file-alt"></i> Basic Information</h5>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Enter document title']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'document_number')->textInput([
                    'maxlength' => true, 
                    'placeholder' => 'Auto-generated if left empty',
                    'readonly' => !$model->isNewRecord
                ]) ?>
            </div>
        </div>
        
        <?= $form->field($model, 'description')->textarea(['rows' => 3, 'placeholder' => 'Enter document description (optional)']) ?>
    </div>

    <!-- Company Section (Super Admin Only) -->
    <?php if ($user->role === 'superadmin'): ?>
        <div class="form-section">
            <h5><i class="fas fa-sitemap"></i> Company/Branch</h5>
            <?= $form->field($model, 'company_id')->dropDownList(
                $companyList,
                ['prompt' => 'Select Company/Branch', 'id' => 'documents-company_id']
            )->label('Company/Branch') ?>
        </div>
    <?php else: ?>
        <?= $form->field($model, 'company_id')->hiddenInput(['value' => $user->company_id])->label(false) ?>
    <?php endif; ?>

    <!-- Meeting Context Section -->
    <div class="form-section">
        <h5><i class="fas fa-calendar-alt"></i> Meeting Context (Optional)</h5>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'meeting_id')->dropDownList(
                    $meetingsList,
                    ['prompt' => 'Select Meeting (optional)', 'id' => 'documents-meeting_id']
                ) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'agenda_item_id')->dropDownList(
                    $agendaItemsList,
                    ['prompt' => 'Select Agenda Item (optional)', 'id' => 'documents-agenda_item_id']
                ) ?>
            </div>
        </div>
    </div>

    <!-- Document Classification Section -->
    <div class="form-section">
        <h5><i class="fas fa-tags"></i> Document Classification</h5>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'category')->dropDownList(
                    [
                        'Board Papers' => 'Board Papers',
                        'Minutes' => 'Minutes',
                        'Financial' => 'Financial',
                        'Legal' => 'Legal',
                        'Policy' => 'Policy',
                        'Reports' => 'Reports',
                        'Correspondence' => 'Correspondence',
                        'Other' => 'Other',
                    ],
                    ['prompt' => 'Select Category']
                ) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'sub_category')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., Annual Report, Board Resolution'
                ]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'document_type')->dropDownList(
                    [
                        'Minutes' => 'Minutes',
                        'Agenda' => 'Agenda',
                        'Budget Report' => 'Budget Report',
                        'Financial Statement' => 'Financial Statement',
                        'Proposal' => 'Proposal',
                        'Resolution' => 'Resolution',
                        'Policy Document' => 'Policy Document',
                        'Contract' => 'Contract',
                        'Presentation' => 'Presentation',
                        'Memo' => 'Memo',
                        'Letter' => 'Letter',
                        'Other' => 'Other',
                    ],
                    ['prompt' => 'Select Document Type']
                ) ?>
            </div>
        </div>
    </div>

    <!-- File Upload Section -->
    <div class="form-section">
        <h5><i class="fas fa-upload"></i> File Upload</h5>
        <?= $form->field($model, 'file')->fileInput([
            'accept' => '.pdf,.doc,.docx,.xlsx,.xls,.jpg,.png,.jpeg'
        ])->label('Upload File' . (!$model->isNewRecord ? ' (Leave empty to keep current file)' : '')) ?>
        <small class="form-text text-muted">
            Allowed formats: PDF, DOC, DOCX, XLSX, XLS, JPG, PNG, JPEG (Max: 10MB)
        </small>
        <?php if (!$model->isNewRecord && $model->file_path): ?>
            <div class="mt-2 alert alert-info">
                <strong>Current file:</strong> 
                <?= Html::a($model->file_name, ['view-file', 'id' => $model->id], ['target' => '_blank']) ?>
                <small class="d-block mt-1">Size: <?= Yii::$app->formatter->asShortSize($model->file_size) ?></small>
            </div>
        <?php endif; ?>
    </div>

    <!-- Security & Access Section -->
    <div class="form-section">
        <h5><i class="fas fa-shield-alt"></i> Security & Access Control</h5>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'confidentiality_level')->dropDownList(
                    Documents::getConfidentialityLevels(),
                    ['prompt' => 'Select Confidentiality Level']
                ) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList(
                    Documents::getStatuses(),
                    ['prompt' => 'Select Status']
                ) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'responsible_person')->dropDownList(
                    $usersList ?? [],
                    ['prompt' => 'Select Responsible Person (optional)']
                ) ?>
            </div>
        </div>
    </div>

    <!-- Version & Expiry Section -->
    <div class="form-section">
        <h5><i class="fas fa-calendar-check"></i> Version & Expiry</h5>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'version')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., 1.0'
                ]) ?>
            </div>
            <div class="col-md-8">
                <?= $form->field($model, 'version_notes')->textarea([
                    'rows' => 2,
                    'placeholder' => 'Notes about this version (optional)'
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'expiry_date')->input('date') ?>
            </div>
        </div>
    </div>

    <!-- Form buttons -->
    <div class="form-group d-flex gap-2">
        <?= Html::submitButton(
            $model->isNewRecord ? '<i class="fas fa-upload"></i> Upload Document' : '<i class="fas fa-save"></i> Update Document',
            ['class' => 'btn btn-outline-primary']
        ) ?>
        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>