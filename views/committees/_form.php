<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Committees;

/* @var $this yii\web\View */
/* @var $model app\models\Committees */
/* @var $form yii\widgets\ActiveForm */
/* @var $company_id int */
/* @var $companyList array */   // parent + self + children
/* @var $isSuperAdmin bool */
?>
<?php $form = ActiveForm::begin(['id' => 'committee-form']); ?>

<!-- COMPANY SELECTION (Always dropdown, auto-select current one) -->
<?= $form->field($model, 'company_id')->dropDownList(
    $companyList,
    [
        'class' => 'form-select',
        'prompt' => 'Select Company',
        'options' => [
            $company_id => ['Selected' => true] // auto-select
        ]
    ]
) ?>

<!-- COMMITTEE NAME -->
<?= $form->field($model, 'name')->textInput([
    'maxlength' => true,
    'placeholder' => 'Enter committee name',
    'class' => 'form-control'
]) ?>

<!-- BOARD DROPDOWN -->
<?= $form->field($model, 'board_id')->dropDownList(
    $boards,
    [
        'prompt' => 'Select Board',
        'class' => 'form-select'
    ]
) ?>

<!-- DESCRIPTION -->
<?= $form->field($model, 'description')->textarea([
    'rows' => 4,
    'placeholder' => 'Enter committee description',
    'class' => 'form-control'
]) ?>

<!-- STATUS -->
<?= $form->field($model, 'status')->dropDownList(
    Committees::getStatusOptions(),
    [
        'prompt' => 'Select Status',
        'class' => 'form-select'
    ]
) ?>

<!-- BUTTONS -->
<div class="form-group d-flex">
    <?= Html::submitButton('Save Committee', ['class' => 'btn btn-success']) ?>
    <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
</div>

<?php ActiveForm::end(); ?>
