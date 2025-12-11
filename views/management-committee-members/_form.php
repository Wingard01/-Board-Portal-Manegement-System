<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\ManagementCommittee;
use app\models\Users;

$committees = ArrayHelper::map(ManagementCommittee::find()->all(), 'id', 'name');
$users = ArrayHelper::map(Users::find()->all(), 'id', 'fullname');
?>

<div class="management-committee-members-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'committee_id')->dropDownList($committees, ['prompt'=>'Select Committee']) ?>

    <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt'=>'Select Member']) ?>

    <?= $form->field($model, 'role')->dropDownList([
        'Chairperson' => 'Chairperson',
        'Secretary' => 'Secretary',
        'Member' => 'Member',
    ], ['prompt'=>'Select Role']) ?>

    <?= $form->field($model, 'date_joined')->input('date') ?>

    <?= $form->field($model, 'date_left')->input('date') ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
