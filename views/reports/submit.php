<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\CompanyReport;
use app\models\Department;
use app\models\Committee;
use app\models\Board;

$this->title = 'Submit Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $companyId]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="company-report-submit">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Submit New Report</h3>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'report_type')->dropDownList(CompanyReport::getReportTypeOptions(), [
                        'prompt' => 'Select Report Type'
                    ]) ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'source_type')->dropDownList(CompanyReport::getSourceTypeOptions(), [
                        'id' => 'source-type',
                        'prompt' => 'Select Source Type'
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <div id="department-field" style="display: none;">
                        <?= $form->field($model, 'source_id')->dropDownList(
                            ArrayHelper::map($departments, 'id', 'name'),
                            ['prompt' => 'Select Department']
                        )->label('Department') ?>
                    </div>
                    
                    <div id="committee-field" style="display: none;">
                        <?= $form->field($model, 'source_id')->dropDownList(
                            ArrayHelper::map($committees, 'id', 'name'),
                            ['prompt' => 'Select Committee']
                        )->label('Committee') ?>
                    </div>
                    
                    <div id="board-field" style="display: none;">
                        <?= $form->field($model, 'source_id')->dropDownList(
                            ArrayHelper::map($boards, 'id', 'name'),
                            ['prompt' => 'Select Board']
                        )->label('Board') ?>
                    </div>
                    
                    <div id="general-field" style="display: none;">
                        <?= $form->field($model, 'source_id')->hiddenInput(['value' => 0])->label(false) ?>
                        <div class="form-group">
                            <label class="control-label">Source</label>
                            <div class="form-control" style="height: auto; background-color: #f8f9fa;">
                                <?= $model->source_type == 'agm' ? 'Annual General Meeting' : 'Company Level' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'report_period_start')->input('date') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'report_period_end')->input('date') ?>
                </div>
            </div>
            
            <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'file')->fileInput()->hint('Allowed files: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT') ?>
                </div>
            </div>
            
            <div class="form-group">
                <?= Html::submitButton('Submit Report', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Cancel', ['index', 'company_id' => $companyId], ['class' => 'btn btn-primary']) ?>
            </div>
            
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    $('#source-type').change(function() {
        var sourceType = $(this).val();
        
        // Hide all fields first
        $('#department-field, #committee-field, #board-field, #general-field').hide();
        
        // Show appropriate field
        if (sourceType === 'department') {
            $('#department-field').show();
        } else if (sourceType === 'committee') {
            $('#committee-field').show();
        } else if (sourceType === 'board') {
            $('#board-field').show();
        } else if (sourceType === 'agm' || sourceType === 'company') {
            $('#general-field').show();
            var label = sourceType === 'agm' ? 'Annual General Meeting' : 'Company Level';
            $('#general-field .form-control').text(label);
        }
    });
    
    // Trigger change on page load
    $('#source-type').trigger('change');
JS);
?>