<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="minutes-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        'draft' => 'Draft',
        'approved' => 'Approved'
    ]) ?>

    <?= $form->field($model, 'documentFile')->fileInput() ?>

    <?php if ($model->file_path): ?>
        <p>Current File: 
            <?= Html::a(basename($model->file_path), Yii::getAlias('@web/' . $model->file_path), ['target' => '_blank']) ?>
        </p>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Save Minutes', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Back', ['meetings/view', 'id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
