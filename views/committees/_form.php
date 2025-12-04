<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Committees;

/* @var $this yii\web\View */
/* @var $model app\models\Committees */
/* @var $form yii\widgets\ActiveForm */
/* @var $company_id int */
/* @var $departments array */
/* @var $companyName string */
/* @var $isSuperAdmin bool */
?>

<?php $form = ActiveForm::begin(); ?>

<?php if ($isSuperAdmin): ?>
    <?= $form->field($model, 'company_id')->dropDownList(
        \yii\helpers\ArrayHelper::map(
            \app\models\Company::find()->all(), 
            'id', 
            'name'
        ),
        ['prompt' => 'Select Company', 'class' => 'form-select']
    ) ?>
<?php else: ?>
    <!-- Display company as read-only for regular users -->
    <div class="form-group">
        <label class="control-label">Company</label>
        <div class="form-control" style="background-color: #f8f9fa; height: 32px;">
            <?= Html::encode($companyName) ?>
        </div>
        <small class="form-text text-muted">Your committee will be associated with your company.</small>
        <?= $form->field($model, 'company_id')->hiddenInput(['value' => $company_id])->label(false) ?>
    </div>
<?php endif; ?>

<?= $form->field($model, 'name')->textInput([
    'maxlength' => true, 
    'placeholder' => 'Enter committee name',
    'class' => 'form-control'
]) ?>

<?= $form->field($model, 'department_id')->dropDownList(
    $departments,
    ['prompt' => 'Select Department', 'class' => 'form-select']
) ?>

<?= $form->field($model, 'description')->textarea([
    'rows' => 4, 
    'placeholder' => 'Enter committee description',
    'class' => 'form-control'
]) ?>

<?= $form->field($model, 'status')->dropDownList(
    Committees::getStatusOptions(),
    ['prompt' => 'Select Status', 'class' => 'form-select']
) ?>

<div class="form-group d-flex">
    <?= Html::submitButton('Save Committee', ['class' => 'btn btn-success']) ?>
    <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
</div>

<?php ActiveForm::end(); ?>