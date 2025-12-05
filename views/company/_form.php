<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Company */
/* @var $form yii\widgets\ActiveForm */
/* @var $disableGroupSelect bool optional */
?>

<div class="company-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row mb-2">
        <div class="col-md-6"><?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'registration_number')->textInput(['maxlength' => true]) ?></div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6"><?= $form->field($model, 'tax_id')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'industry')->textInput(['maxlength' => true]) ?></div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6"><?= $form->field($model, 'headquarters')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'contact_phone')->textInput(['maxlength' => true]) ?></div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6"><?= $form->field($model, 'contact_email')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'website')->textInput(['maxlength' => true]) ?></div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6"><?= $form->field($model, 'logo')->fileInput() ?></div>
        <div class="col-md-6"><?= $form->field($model, 'status')->dropDownList(['Active' => 'Active', 'Inactive' => 'Inactive']) ?></div>
    </div>

    <div class="row mb-2">
        <div class="col-md-6"><?= $form->field($model, 'size')->textInput(['placeholder' => 'Number of employees']) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'incorporation_date')->input('date') ?></div>
    </div>

    <div class="mb-3"><?= $form->field($model, 'description')->textarea(['rows' => 3]) ?></div>

    <div class="row mb-2">
        <!-- <div class="col-md-6">
            < ?= $form->field($model, 'parent_id')->dropDownList(
                \yii\helpers\ArrayHelper::map(\app\models\Company::find()->all(), 'id', 'name'),
                ['prompt'=>'Select Parent Company']
            ) ?>
        </div> -->

        <!-- <div class="col-md-6">
            < ?= $form->field($model, 'group_id')->dropDownList(
                \yii\helpers\ArrayHelper::map(\app\models\Group::find()->all(), 'id', 'name'),
                [
                    'prompt'=>'Select Group',
                    'disabled'=>!empty($disableGroupSelect),
                ]
            ) ?>
        </div> -->
    </div>

    <div class="form-group d-flex gap-2">
        <?= Html::submitButton('Save Company', ['class' => 'btn btn-outline-primary']) ?>
        <?php
        $companyId = Yii::$app->user->identity->role === 'superadmin'
            ? $model->id              // superadmin can view any company
            : Yii::$app->user->identity->company_id; // ordinary user only their own company
        ?>

        <?= Html::a('Cancel', ['company/view', 'id' => $companyId], [
            'class' => 'btn btn-outline-secondary'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>