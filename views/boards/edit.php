<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Boards */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Edit Board: ' . $model->name;
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <div class="card p-4 shadow-sm">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'company_id')->textInput(['type' => 'number', 'placeholder' => 'Enter Company ID (dummy for now)']) ?>

        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

        <?= $form->field($model, 'status')->dropDownList([
            'Active' => 'Active',
            'Inactive' => 'Inactive',
        ], ['prompt' => 'Select Status']) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Update', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Cancel', ['boards/view', 'id' => $model->id], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
