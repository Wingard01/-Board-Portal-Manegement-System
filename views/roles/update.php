<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AuthItem $model */

$this->title = 'Update Role: ' . $model->name;
?>

<div class="role-update">
    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Update Role', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancel', Yii::$app->request->referrer ?:['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

    <?php ActiveForm::end(); ?>
</div>
