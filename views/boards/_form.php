<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Company;

/* @var $this yii\web\View */
/* @var $model app\models\Board */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="board-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'company_id')->dropDownList(
                ArrayHelper::map(Company::find()->all(), 'id', 'name'),
                ['prompt' => 'Select a Company']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'e.g., Board of Directors']) ?>
        </div>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea(['rows' => 3, 'placeholder' => 'Describe the board’s responsibilities, roles, and objectives...']) ?>
    </div>

    <div class="form-group d-flex gap-2">
        <?= Html::submitButton('Save Board', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
