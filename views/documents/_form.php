<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Meetings;
use app\models\AgendaItems;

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
");

// Get initial meetings and agenda items if model has values
$meetingsList = [];
$agendaItemsList = [];

if (!$model->isNewRecord && $model->company_id) {
    $meetingsList = ArrayHelper::map(
        Meetings::find()->where(['company_id' => $model->company_id])->all(),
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

$this->registerJs("
// URLs for AJAX calls
var getMeetingsUrl = '" . Url::to(['documents/get-meetings']) . "';
var getAgendaItemsUrl = '" . Url::to(['documents/get-agenda-items']) . "';

// When company changes, load meetings
$('#documents-company_id').change(function() {
    var companyId = $(this).val();
    
    // Clear dependent dropdowns
    $('#documents-meeting_id').html('<option value=\"\">Select Meeting</option>');
    $('#documents-agenda_item_id').html('<option value=\"\">Select Agenda Item (optional)</option>');
    
    if (companyId) {
        $.ajax({
            url: getMeetingsUrl,
            type: 'GET',
            data: {company_id: companyId},
            dataType: 'json',
            success: function(data) {
                var options = '<option value=\"\">Select Meeting</option>';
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
    
    // Clear agenda items dropdown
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
    
    <!-- Organization Hierarchy Section -->
    <div class="form-section">
        <h5><i class="fas fa-sitemap"></i> Organization Hierarchy</h5>
        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'company_id')->dropDownList(
                    $companyList,
                    [
                        'prompt' => 'Select Company/Branch',
                        'id' => 'documents-company_id'
                    ]
                )->label('Company/Branch') ?>
                <small class="form-text text-muted">
                    Select the company or branch this document belongs to
                </small>
            </div>
        </div>
    </div>

    <!-- Meeting Context Section -->
    <div class="form-section">
        <h5><i class="fas fa-calendar-alt"></i> Meeting Context</h5>
        <div class="row mb-2">
            <div class="col-md-6">
                <?= $form->field($model, 'meeting_id')->dropDownList(
                    $meetingsList,
                    [
                        'prompt' => 'Select Meeting',
                        'id' => 'documents-meeting_id'
                    ]
                ) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'agenda_item_id')->dropDownList(
                    $agendaItemsList,
                    [
                        'prompt' => 'Select Agenda Item (optional)',
                        'id' => 'documents-agenda_item_id'
                    ]
                ) ?>
            </div>
        </div>
    </div>

    <!-- Document Details Section -->
    <div class="form-section">
        <h5><i class="fas fa-file-alt"></i> Document Details</h5>
        <div class="row mb-2">
            <div class="col-md-6">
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
                        'Other' => 'Other',
                    ],
                    [
                        'prompt' => 'Select Document Type',
                        'id' => 'documents-document_type'
                    ]
                ) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'file')->fileInput([
                    'accept' => '.pdf,.doc,.docx,.xlsx,.xls,.jpg,.png,.jpeg'
                ])->label('Upload File') ?>
                <small class="form-text text-muted">
                    Allowed formats: PDF, DOC, DOCX, XLSX, XLS, JPG, PNG, JPEG (Max: 10MB)
                </small>
                <?php if (!$model->isNewRecord && $model->file_path): ?>
                    <div class="mt-2">
                        <strong>Current file:</strong> 
                        <?= Html::a($model->file_name, ['view-file', 'id' => $model->id], ['target' => '_blank']) ?>
                    </div>
                <?php endif; ?>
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