<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Department';
$this->params['breadcrumbs'][] = ['label' => 'Departments', 'url' => ['all-departments']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="departments-create">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="panel-body">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal']]); ?>

            <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                <?= $form->field($model, 'company_id', [
                    'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                    'labelOptions' => ['class' => 'col-sm-3 control-label']
                ])->dropDownList($companies, [
                    'prompt' => '-- Select Company --',
                    'class' => 'form-control',
                    'id' => 'company-select'
                ]) ?>
            <?php endif; ?>

            <?= $form->field($model, 'name', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->textInput(['maxlength' => true, 'placeholder' => 'Enter department name']) ?>

            <?= $form->field($model, 'code', [
                'template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->textInput(['maxlength' => true, 'placeholder' => 'e.g., FIN, HR, IT'])
                ->hint('Unique department code') ?>

            <?= $form->field($model, 'description', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->textarea(['rows' => 4, 'placeholder' => 'Enter department description']) ?>

            <?= $form->field($model, 'department_head', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList($users, [
                'prompt' => '-- Select Department Head --',
                'class' => 'form-control',
                'id' => 'department-head-select'
            ]) ?>

            <?= $form->field($model, 'parent_department_id', [
                'template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList($departments, [
                'prompt' => '-- Select Parent Department (Optional) --',
                'class' => 'form-control',
                'id' => 'parent-department-select'
            ])->hint('Leave empty if this is a top-level department') ?>

            <?= $form->field($model, 'oversight_committee_id', [
                'template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList($committees, [
                'prompt' => '-- Select Committee (Optional) --',
                'class' => 'form-control',
                'id' => 'committee-select'
            ])->hint('Committee responsible for oversight') ?>

            <?= $form->field($model, 'status', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList(\app\models\Departments::getStatusOptions(), ['class' => 'form-control']) ?>

            <?= $form->field($model, 'established_date', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->input('date', ['class' => 'form-control']) ?>

            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <?= Html::submitButton('Create Department', ['class' => 'btn btn-success']) ?>
                    <?= Html::a('Cancel', ['all-departments'], ['class' => 'btn btn-default']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// AJAX for dynamic dropdowns when company changes
if (Yii::$app->user->identity->isSuperAdmin()):
?>
<script>
$(document).ready(function() {
    $('#company-select').on('change', function() {
        var companyId = $(this).val();
        
        if (companyId) {
            // Load users
            $.ajax({
                url: '<?= \yii\helpers\Url::to(['departments/get-company-users']) ?>',
                data: {company_id: companyId},
                success: function(data) {
                    var options = '<option value="">-- Select Department Head --</option>';
                    $.each(data, function(index, user) {
                        options += '<option value="' + user.id + '">' + user.name + '</option>';
                    });
                    $('#department-head-select').html(options);
                }
            });

            // Load departments
            $.ajax({
                url: '<?= \yii\helpers\Url::to(['departments/get-company-departments']) ?>',
                data: {company_id: companyId},
                success: function(data) {
                    var options = '<option value="">-- Select Parent Department (Optional) --</option>';
                    $.each(data, function(index, dept) {
                        options += '<option value="' + dept.id + '">' + dept.name + '</option>';
                    });
                    $('#parent-department-select').html(options);
                }
            });

            // Load committees
            $.ajax({
                url: '<?= \yii\helpers\Url::to(['departments/get-company-committees']) ?>',
                data: {company_id: companyId},
                success: function(data) {
                    var options = '<option value="">-- Select Committee (Optional) --</option>';
                    $.each(data, function(index, committee) {
                        options += '<option value="' + committee.id + '">' + committee.name + '</option>';
                    });
                    $('#committee-select').html(options);
                }
            });
        } else {
            $('#department-head-select').html('<option value="">-- Select Department Head --</option>');
            $('#parent-department-select').html('<option value="">-- Select Parent Department (Optional) --</option>');
            $('#committee-select').html('<option value="">-- Select Committee (Optional) --</option>');
        }
    });
});
</script>
<?php endif; ?>