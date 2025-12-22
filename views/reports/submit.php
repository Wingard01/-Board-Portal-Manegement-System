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

<!-- Reused Styling from Add Company Page -->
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
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i {
        color: rgb(10, 12, 14);
        font-size: 1.1rem;
    }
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
    .icon-circle i {
        color: #000;
        font-size: 10px;
    }
    .form-control:not(textarea), .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }
    textarea.form-control {
        min-height: 100px;
    }
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    ::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }
</style>

<div class="company-report-submit">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h4 class="form-header">
                    <span class="icon-circle"><i class="fa fa-plus"></i></span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <hr class="double-line">

                <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'report_type')->dropDownList(CompanyReport::getReportTypeOptions(), ['prompt' => 'Select Report Type']) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'source_type')->dropDownList(CompanyReport::getSourceTypeOptions(), ['id' => 'source-type', 'prompt' => 'Select Source Type']) ?>
                    </div>

                    <div class="col-md-6">
                        <div id="department-field" style="display:none;">
                            <?= $form->field($model, 'source_id')->dropDownList(ArrayHelper::map($departments, 'id', 'name'), ['prompt' => 'Select Department'])->label('Department') ?>
                        </div>
                        <div id="committee-field" style="display:none;">
                            <?= $form->field($model, 'source_id')->dropDownList(ArrayHelper::map($committees, 'id', 'name'), ['prompt' => 'Select Committee'])->label('Committee') ?>
                        </div>
                        <div id="board-field" style="display:none;">
                            <?= $form->field($model, 'source_id')->dropDownList(ArrayHelper::map($boards, 'id', 'name'), ['prompt' => 'Select Board'])->label('Board') ?>
                        </div>
                        <div id="general-field" style="display:none;">
                            <?= $form->field($model, 'source_id')->hiddenInput(['value' => 0])->label(false) ?>
                            <div class="form-group">
                                <label class="control-label">Source</label>
                                <div class="form-control" style="height:auto; background:#f8f9fa;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="row">
                    <div class="col-md-6">
                        < ?= $form->field($model, 'report_period_start')->input('date') ?>
                    </div>
                    <div class="col-md-6">
                        < ?= $form->field($model, 'report_period_end')->input('date') ?>
                    </div>
                </div> -->

                <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'file')->fileInput()->hint('Allowed: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT') ?>
                    </div>
                </div>

                <div class="form-group d-flex gap-3">
                    <?= Html::submitButton('Submit Report', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Cancel', ['index', 'company_id' => $companyId], ['class' => 'btn btn-primary']) ?>
                </div>

                <?php ActiveForm::end() ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$('#source-type').change(function() {
    var sourceType = $(this).val();

    $('#department-field, #committee-field, #board-field, #general-field').hide();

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
$('#source-type').trigger('change');
JS);
?>
