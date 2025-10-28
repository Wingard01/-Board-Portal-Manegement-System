<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Departments;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */
/* @var $currentUser app\models\Users */

$this->title = 'Add Planning Tool';
?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add Planning Tool to <?= Html::encode($currentUser->company->name) ?></h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Enter tool title']) ?>
                    
                    <?= $form->field($model, 'description')->textarea(['rows' => 4, 'placeholder' => 'Enter tool description']) ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'start_date')->input('date') ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'end_date')->input('date') ?>
                        </div>
                    </div>

                    <!-- Company Display (Readonly for Company Admin) -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company</label>
                        <input type="text" class="form-control" value="<?= Html::encode($currentUser->company->name) ?>" readonly>
                        <div class="form-text">
                            <small class="text-muted">Planning tool will be automatically added to your company.</small>
                        </div>
                        <?= $form->field($model, 'company_id')->hiddenInput(['value' => $currentUser->company_id])->label(false) ?>
                    </div>

                    <!-- Department Selection (Filtered by company) -->
                    <?= $form->field($model, 'department_id')->dropDownList(
                        ArrayHelper::map(
                            Departments::find()->where(['company_id' => $currentUser->company_id])->all(), 
                            'id', 
                            'name'
                        ),
                        ['prompt' => 'Select Department (optional)']
                    ) ?>

                    <?= $form->field($model, 'status')->dropDownList([
                        'Pending' => 'Pending',
                        'In Progress' => 'In Progress',
                        'Completed' => 'Completed',
                    ], ['prompt' => 'Select Status']) ?>

                    <div class="text-end mt-4">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('Create Planning Tool', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>