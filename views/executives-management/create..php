
<?php
// ============================================
// views/executive-management/create.php
// ============================================

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Appoint Executive';
$this->params['breadcrumbs'][] = ['label' => 'Executive Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="executive-management-create">
    <div class="page-header">
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-muted">Add a new executive to the management team</p>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal']]); ?>

            <?= $form->field($model, 'user_id', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($users, 'id', function($user) {
                    return $user->name . ' (' . $user->email . ')';
                }), ['prompt' => '-- Select User --', 'class' => 'form-control']) ?>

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

            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <?= Html::submitButton('<i class="fa fa-check"></i> Appoint Executive', ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fa fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-default']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>