<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Company;
use app\models\Departments;
use app\models\BoardMembers;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */
/* @var $form yii\widgets\ActiveForm */

$this->title = 'Update Planning Tool: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Planning Tools', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="planning-tools-update container-fluid py-4">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card shadow-sm p-4">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

        <?= $form->field($model, 'company_id')->dropDownList(
            Company::find()->select(['name', 'id'])->indexBy('id')->column(),
            ['prompt' => 'Select Company']
        ) ?>

        <?= $form->field($model, 'department_id')->dropDownList(
            Departments::find()->select(['name', 'id'])->indexBy('id')->column(),
            ['prompt' => 'Select Department (Optional)']
        ) ?>

        <?= $form->field($model, 'board_member_id')->dropDownList(
            BoardMembers::find()->select(['id', 'id'])->indexBy('id')->column(),
            ['prompt' => 'Select Board Member (Optional)']
        ) ?>

        <?= $form->field($model, 'start_date')->input('date') ?>

        <?= $form->field($model, 'end_date')->input('date') ?>

        <?= $form->field($model, 'status')->dropDownList([
            'Pending' => 'Pending',
            'In Progress' => 'In Progress',
            'Completed' => 'Completed'
        ]) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
