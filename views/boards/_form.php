<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Company;

/* @var $this yii\web\View */
/* @var $model app\models\Boards */
/* @var $form yii\widgets\ActiveForm */

$user = Yii::$app->user->identity;
$isSuperAdmin = $user->isSuperAdmin(); // assuming this method exists
?>

<div class="board-form">

    <?php $form = Bootstrap5ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?php if ($isSuperAdmin): ?>
                <?= $form->field($model, 'company_id')->dropDownList(
                    ArrayHelper::map(Company::find()->all(), 'id', 'name'),
                    ['prompt' => 'Select a Company']
                ) ?>
            <?php else: ?>
                <!-- Hidden input for company_id -->
                <?= Html::activeHiddenInput($model, 'company_id', ['value' => $user->company_id]) ?>

                <!-- Display company name as plain text -->
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" class="form-control" value="<?= Html::encode($user->company->name ?? '') ?>" readonly>
                </div>
            <?php endif; ?>


        </div>


        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'placeholder' => 'e.g., Board of Directors'
            ]) ?>
        </div>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea([
            'rows' => 3,
            'placeholder' => 'Describe the board’s responsibilities, roles, and objectives...'
        ]) ?>
    </div>

    <div class="form-group d-flex gap-2">
        <?= Html::submitButton('Save Board', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a(
            'Cancel',
            Yii::$app->request->referrer ?: ['index'],
            ['class' => 'btn btn-outline-secondary']
        ) ?>
    </div>

    <?php Bootstrap5ActiveForm::end(); ?>
</div>