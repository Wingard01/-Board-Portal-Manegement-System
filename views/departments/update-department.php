<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Update Department: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Departments', 'url' => ['all-departments']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view-department', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="departments-update">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="panel-body">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal']]); ?>

            <?= $form->field($model, 'name', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->textInput(['maxlength' => true]) ?>

            <?= $form->field($model, 'code', [
                'template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->textInput(['maxlength' => true])
                ->hint('Unique department code') ?>

            <?= $form->field($model, 'description', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->textarea(['rows' => 4]) ?>

            <?= $form->field($model, 'department_head', [
                'template' => '{label}<div class="col-sm-9">{input}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList($users, [
                'prompt' => '-- Select Department Head --',
                'class' => 'form-control'
            ]) ?>

            <?= $form->field($model, 'parent_department_id', [
                'template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList($departments, [
                'prompt' => '-- Select Parent Department (Optional) --',
                'class' => 'form-control'
            ])->hint('Leave empty if this is a top-level department') ?>

            <?= $form->field($model, 'oversight_committee_id', [
                'template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>',
                'labelOptions' => ['class' => 'col-sm-3 control-label']
            ])->dropDownList($committees, [
                'prompt' => '-- Select Committee (Optional) --',
                'class' => 'form-control'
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
                    <?= Html::submitButton('Update Department', ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Cancel', ['all-departments'], ['class' => 'btn btn-default']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>