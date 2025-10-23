<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $model->isNewRecord ? 'Add Member' : 'Edit Member';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <?php if (Yii::$app->user->can($model->isNewRecord ? 'board-member.create' : 'board-member.update')): ?>
        <?php $form = ActiveForm::begin([
            'id' => 'board-member-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{hint}\n{error}",
                'options' => ['class' => 'mb-3'],
                'labelOptions' => ['class' => 'form-label'],
                'errorOptions' => ['class' => 'text-danger small'],
            ],
        ]); ?>

        <!-- Board Selection -->
        <?= $form->field($model, 'board_id')->dropDownList($boards, [
            'prompt' => 'Select Board'
        ]) ?>

        <!-- User Selection -->
        <?= $form->field($model, 'user_id')->dropDownList($users, [
            'prompt' => 'Select User'
        ]) ?>

        <!-- RBAC Role Selection -->
        <?= $form->field($model, 'role')->dropDownList(
            yii\helpers\ArrayHelper::map(
                Yii::$app->authManager->getRoles(), // fetch all RBAC roles
                'name', // key
                'description' // value
            ),
            ['prompt' => 'Select Role']
        ) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton($model->isNewRecord ? 'Save' : 'Update', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Cancel', ['board-members/index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    <?php else: ?>
        <div class="alert alert-danger">
            You do not have permission to <?= $model->isNewRecord ? 'add' : 'edit' ?> board members.
        </div>
    <?php endif; ?>
</div>
