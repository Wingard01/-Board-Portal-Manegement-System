<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AuthItem $model */

$this->title = 'Update Role: ' . $model->name;
?>

<style>
/* Card & Form Header */
.role-update .form-header {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.role-update .icon-circle {
    background-color: #fff;
    border: 2px solid #000;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
}
.role-update .icon-circle i {
    color: #000;
    font-size: 10px;
}

/* Card */
.role-update .card {
    border: 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* Double line under header */
.role-update .double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 20px;
    position: relative;
}
.role-update .double-line::after {
    content: '';
    display: block;
    width: 100%;
    border-top: 2px solid #1a73e8;
    position: absolute;
    top: 3px;
    left: 0;
}

/* Form controls */
.role-update .form-control,
.role-update textarea.form-control {
    height: 32px !important;
    padding: 4px 8px !important;
    font-size: 0.9rem;
}
.role-update textarea.form-control {
    min-height: 100px;
}

/* Labels */
.role-update label {
    font-weight: 700;
    color: #4b4a4aff;
    margin-bottom: 4px;
}

/* Buttons */
.role-update .form-group.d-flex {
    justify-content: flex-start;
    gap: 8px;
}
.role-update .form-group.d-flex .btn {
    width: 140px;
    text-align: center;
}
.role-update .btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.role-update .btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
</style>

<div class="role-update">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-edit"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?php $form = ActiveForm::begin([
                'options' => ['autocomplete' => 'off'],
                'fieldConfig' => ['labelOptions' => ['class' => 'fw-bold']],
            ]); ?>

            <!-- Role Name -->
            <div class="mb-3">
                <?= $form->field($model, 'name')->textInput(['placeholder' => 'Enter role name']) ?>
            </div>

            <!-- Role Description -->
            <div class="mb-3">
                <?= $form->field($model, 'description')->textarea([
                    'placeholder' => 'Enter role description',
                    'rows' => 4
                ]) ?>
            </div>

            <!-- Buttons -->
            <div class="form-group d-flex mt-3">
                <?= Html::submitButton('Update Role', ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>
