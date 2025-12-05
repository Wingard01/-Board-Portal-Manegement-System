<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Edit Group: ' . Html::encode($model->name);
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['all-groups']];
$this->params['breadcrumbs'][] = 'Edit Group';

$css = <<<CSS
.group-edit h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.group-edit .fa-pen {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}
.group-edit .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
}
.group-edit .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
CSS;
$this->registerCss($css);
?>

<div class="group-edit shadow-card">
    <div class="row mb-3">
        <div class="col">
            <h4><i class="fa fa-pen"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col text-end">
            <?= Html::a('<i class="fa fa-arrow-left"></i>&nbsp;Back', ['all-groups'], ['class' => 'btn btn-secondary btn-sm']) ?>
        </div>
    </div>

    <div class="group-form mt-3">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fa fa-save"></i> Save Changes', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
