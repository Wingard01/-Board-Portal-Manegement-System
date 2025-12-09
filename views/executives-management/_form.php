<?php


use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

?>

<div class="executive-management-form">
    <div class="page-header">
        <h1><?= $model->isNewRecord ? 'Appoint Executive' : 'Update Executive' ?></h1>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal']]); ?>

            <?php if (!$model->isNewRecord): ?>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Current User</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">
                            <strong><?= Html::encode($model->user->name ?? 'Unknown') ?></strong>
                            (<?= Html::encode($model->user->email ?? '') ?>)
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <?= $form->field($model, 'position', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(\app\models\ExecutiveManagement::getPositions(), ['prompt' => '-- Select Position --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'reports_to_user_id', ['template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($executives, 'user_id', function($exec) {
                    return $exec->user->name . ' (' . $exec->position . ')';
                }), ['prompt' => 'Board of Directors (CEO)', 'class' => 'form-control'])
                ->hint('Leave empty if reporting directly to the Board') ?>

            <?= $form->field($model, 'reports_to_board_id', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($boards, 'id', 'name'), ['prompt' => '-- Select Board --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'department_id', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($departments, 'id', 'name'), ['prompt' => '-- Select Department --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'appointment_date', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->textInput(['type' => 'date', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'term_end_date', ['template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->textInput(['type' => 'date', 'class' => 'form-control'])
                ->hint('Leave empty for indefinite term') ?>

            <?= $form->field($model, 'responsibilities', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->textarea(['rows' => 6, 'class' => 'form-control']) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= $form->field($model, 'is_active', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                    ->checkbox() ?>
            <?php endif; ?>

            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <?= Html::submitButton('<i class="fa fa-check"></i> ' . ($model->isNewRecord ? 'Appoint' : 'Update'), ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fa fa-times"></i> Cancel', $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id], ['class' => 'btn btn-default']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>