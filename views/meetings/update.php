<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Update Meeting: ' . $model->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="card p-3 shadow-sm">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
    <?= $form->field($model, 'start_time')->input('datetime-local', ['value' => date('Y-m-d\TH:i', strtotime($model->start_time))]) ?>
    <?= $form->field($model, 'end_time')->input('datetime-local', ['value' => date('Y-m-d\TH:i', strtotime($model->end_time))]) ?>
    <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'status')->dropDownList(['scheduled'=>'Scheduled','completed'=>'Completed','cancelled'=>'Cancelled']) ?>

    <div class="form-group">
        <?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Cancel', ['view', 'id' => $model->id], ['class'=>'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
