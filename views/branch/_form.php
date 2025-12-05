<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Company */
/* @var $form yii\widgets\ActiveForm */
/* @var $parentCompanyId int|null - passed from the create action */
?>

<div class="company-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'registration_number')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'tax_id')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'industry')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'headquarters')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'contact_phone')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'contact_email')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'website')->textInput(['maxlength' => true]) ?>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'logo')->fileInput() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList([
                'Active' => 'Active',
                'Inactive' => 'Inactive',
            ]) ?>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'size')->textInput(['placeholder' => 'Number of employees']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'incorporation_date')->input('date') ?>
        </div>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
    </div>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'group_id')->dropDownList(
                ArrayHelper::map(\app\models\Group::find()->all(), 'id', 'name'),
                [
                    'prompt' => 'Select Group',
                    'disabled' => !empty($disableGroupSelect),
                ]
            ) ?>
        </div>

        <?php if (empty($parentCompanyId)): ?>
            <div class="col-md-6">
                <?= $form->field($model, 'parent_id')->dropDownList(
                    ArrayHelper::map(\app\models\Company::find()->all(), 'id', 'name'),
                    ['prompt' => 'Select Parent Company (for Subsidiary)']
                ) ?>
            </div>
        <?php else: ?>
            <?= $form->field($model, 'parent_id')->hiddenInput(['value' => $parentCompanyId])->label(false) ?>
        <?php endif; ?>
    </div>

    <div class="form-group d-flex gap-2">
        <?= Html::submitButton('Save Company', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>