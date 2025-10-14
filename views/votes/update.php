<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Votes */

$this->title = 'Update Vote';
$this->params['breadcrumbs'][] = ['label' => 'Votes', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="votes-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="votes-form">

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'agenda_item_id')->dropDownList(
            \yii\helpers\ArrayHelper::map($agendaItems, 'id', 'title'),
            ['prompt' => 'Select Agenda Item']
        ) ?>

        <?= $form->field($model, 'user_id')->dropDownList(
            \yii\helpers\ArrayHelper::map($users, 'id', 'username'),
            ['prompt' => 'Select User']
        ) ?>

        <?= $form->field($model, 'vote')->dropDownList([
            'yes' => 'Yes',
            'no' => 'No',
            'abstain' => 'Abstain'
        ]) ?>

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>
