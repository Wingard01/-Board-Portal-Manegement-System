<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $users app\models\Users */
/* @var $roles array */
/* @var $assignedRoles array */

$this->title = "Assign Role to " . Html::encode($users->username);
?>

<div class="users-assign-role">
    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin([
        'action' => ['users/assign-role', 'id' => $users->id], // <-- form submits here
        'method' => 'post',
    ]); ?>

    <?= $form->field(new \yii\base\DynamicModel(['role']), 'role')->dropDownList(
        ArrayHelper::map($roles, 'name', 'name'),
        [
            'prompt' => 'Select a role',
            'value' => !empty($assignedRoles) ? array_keys($assignedRoles)[0] : null,
        ]
    ) ?>

    <div class="form-group">
        <?= Html::submitButton('Assign Role', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['users/view', 'id' => $users->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
