<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Role';
?>
<div class="role-create">
    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

    <div class="form-group">
        <?= Html::submitButton('Create Role', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', Yii::$app->request->referrer ?:['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
