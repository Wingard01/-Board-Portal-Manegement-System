<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Update Minutes for: ' . $meeting->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="minutes-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'content')->textarea(['rows' => 6, 'placeholder' => 'Update meeting minutes...']) ?>

    <?= $form->field($model, 'status')->dropDownList([
        'draft' => 'Draft',
        'approved' => 'Approved'
        
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Update Minutes', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Back', ['index', 'meeting_id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
