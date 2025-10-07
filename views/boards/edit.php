<?php

use app\models\Company;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $model app\models\Boards */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Edit Board: ' . $model->name;
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <div class="card p-4 shadow-sm">
        <?php $form = ActiveForm::begin(); ?>

       <?= $form->field($model, 'company_id')->dropDownList(
    ArrayHelper::map(Company::find()->all(), 'id', 'name'),
    ['prompt' => 'Select a Company']
) ?>


        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

        <?= $form->field($model, 'status')->dropDownList([
            'Active' => 'Active',
            'Inactive' => 'Inactive',
        ], ['prompt' => 'Select Status']) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Update', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Cancel', ['boards/index', 'id' => $model->id], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
