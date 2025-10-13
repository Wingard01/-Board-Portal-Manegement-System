<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Meetings;
use app\models\AgendaItems;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
$this->title = $model->isNewRecord  ? 'Upload Document': 'Update Document: ' . $model->file_name;
?>

<div class="container-fluid py-1 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2">
                            <i class="fas fa-file-upload"></i> <?= Html::encode($this->title) ?>
                        </h3>
                        <p class="text-muted mb-0">Attach and manage meeting-related documents below</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'options' => ['enctype' => 'multipart/form-data'],
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'meeting_id')->dropDownList(
                            ArrayHelper::map(Meetings::find()->all(), 'id', 'title'),
                            ['prompt' => 'Select Meeting', 'class' => 'form-select form-select-lg']
                        )->label('Meeting') ?>
                        <div class="form-text text-muted">Select the meeting this document belongs to</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'agenda_item_id')->dropDownList(
                            ArrayHelper::map(AgendaItems::find()->all(), 'id', 'title'),
                            ['prompt' => 'Select Agenda Item (optional)', 'class' => 'form-select form-select-lg']
                        )->label('Agenda Item') ?>
                        <div class="form-text text-muted">Optionally link this document to a specific agenda item</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'document_type')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Minutes, Budget Report, Proposal',
                            'class' => 'form-control form-control-lg',
                        ])->label('Document Type') ?>
                        <div class="form-text text-muted">Provide a short descriptive name for this document</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'status')->dropDownList([
                            'active' => 'Active',
                            'archived' => 'Archived',
                        ], ['class' => 'form-select form-select-lg'])->label('Status') ?>
                        <div class="form-text text-muted">Set the current state of this document</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'file_path')->fileInput([
                            'class' => 'form-control form-control-lg'
                        ])->label('Upload File') ?>
                        <div class="form-text text-muted">Select and upload the document file (PDF, Word, etc.)</div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>
                        <?= Html::submitButton(
                            $model->isNewRecord
                                ? 'Upload Document'
                                : 'Update Document',
                            ['class' => 'btn btn-primary btn-lg px-4']
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card { background-color: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .form-control, .form-select { border-radius: 6px; border: 1px solid #d1d5db; padding: 0.6rem 0.75rem; transition: 0.2s; }
    .form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.2); outline: none; }
    .btn { display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500; border-radius: 6px; padding: 0.5rem 1.2rem; transition: 0.2s; }
    .btn-primary { background-color: #2563eb; color: #fff; border: none; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }
    .btn-secondary { background-color: #6b7280; color: #fff; border: none; }
    .btn-secondary:hover { background-color: #4b5563; transform: translateY(-1px); }
    .form-text { font-size: 0.875rem; color: #6b7280; }
</style>


