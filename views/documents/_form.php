<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Meetings;
use app\models\AgendaItems;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $form yii\widgets\ActiveForm */

$this->registerCss("
    .help-block {
        color: red;
        font-weight: 500;
        margin-top: 2px;
    }
");
?>

<div class="document-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <!-- First row: Meeting & Agenda Item -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'meeting_id')->dropDownList(
                ArrayHelper::map(Meetings::find()->all(), 'id', 'title'),
                ['prompt' => 'Select Meeting']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'agenda_item_id')->dropDownList(
                ArrayHelper::map(AgendaItems::find()->all(), 'id', 'title'),
                ['prompt' => 'Select Agenda Item (optional)']
            ) ?>
        </div>
    </div>

    <!-- Second row: Document Type & File -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'document_type')->textInput([
                'maxlength' => true,
                'placeholder' => 'e.g., Minutes, Budget Report, Proposal'
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'file_path')->fileInput() ?>
        </div>
    </div>

    <!-- Form buttons -->
    <div class="form-group d-flex gap-2">
        <?= Html::submitButton($model->isNewRecord ? 'Upload Document' : 'Update Document', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
