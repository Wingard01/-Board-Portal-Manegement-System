<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Resolutions */
/* @var $form yii\widgets\ActiveForm */
/* @var $agendaItems array */ // Already mapped [id => label]
/* @var $users array */ // Already mapped [id => label]
?>

<?php $form = ActiveForm::begin([
    'fieldConfig' => [
        'template' => "{label}\n{input}\n{hint}\n{error}",
        'options' => ['class' => 'form-group mb-3']
    ]
]); ?>

<!-- Agenda Item Dropdown -->
<div class="form-group">
    <?= $form->field($model, 'agenda_item_id')
        ->dropDownList(
            $agendaItems, // Already mapped, use directly
            [
                'prompt' => 'Select an Agenda Item',
                'class' => 'form-control form-select',
                'required' => true
            ]
        )->label('Agenda Item') ?>
    <div class="field-hint">Select the agenda item this resolution relates to</div>
</div>

<!-- Resolution Text -->
<div class="form-group">
    <?= $form->field($model, 'resolution_text')
        ->textarea([
            'rows' => 6,
            'class' => 'form-control',
            'placeholder' => 'Enter the full text of the resolution...',
            'required' => true
        ])
        ->label('Resolution Text') ?>
    <div class="field-hint">Be clear and specific about the decision being made</div>
</div>

<!-- Resolution Date -->
<div class="form-group">
    <?= $form->field($model, 'resolution_date')
        ->textInput([
            'type' => 'date',
            'class' => 'form-control'
        ])
        ->label('Resolution Date') ?>
    <div class="field-hint">Date when this resolution was made</div>
</div>

<!-- Status Dropdown -->
<div class="form-group">
    <?= $form->field($model, 'status')
        ->dropDownList([
            'proposed' => 'Proposed',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ], [
            'class' => 'form-control form-select',
            'required' => true,
            'id' => 'resolution-status'
        ])->label('Status') ?>
    <div class="field-hint">Current status of this resolution</div>
</div>

<!-- Priority Dropdown - Using integer values -->
<div class="form-group">
    <?= $form->field($model, 'priority')
        ->dropDownList([
            1 => 'Normal Priority',
            2 => 'Urgent Priority',
        ], [
            'class' => 'form-control form-select',
            'required' => true
        ])->label('Priority') ?>
    <div class="field-hint">Urgent resolutions require immediate attention</div>
</div>

<!-- Approved By Dropdown -->
<div class="form-group approved-by-field" id="approved-by-container">
    <?php 
    // Prepare users dropdown - $users is already mapped [id => label]
    $approvedByOptions = $users ?? [];
    
    // Add "Not Approved" option at the beginning
    $approvedByOptions = ['' => '-- Not Approved --'] + $approvedByOptions;
    ?>
    
    <?= $form->field($model, 'approved_by')
        ->dropDownList(
            $approvedByOptions,
            [
                'class' => 'form-control form-select',
                'id' => 'resolution-approved_by'
            ]
        )->label('Approved By') ?>
    <div class="field-hint">Select the company member who approved this resolution (optional)</div>
    
    <?php if (empty($users)): ?>
    <div class="alert alert-warning mt-2" style="font-size: 12px;">
        <i class="fa fa-exclamation-triangle"></i> 
        No company members found. Please check:
        <ul class="mb-0 mt-1">
            <li>Users are assigned to the company</li>
            <li>Users have status = 10 (active)</li>
            <li>Meeting has a company_id assigned</li>
        </ul>
    </div>
    <?php endif; ?>
</div>

<!-- Submit Button -->
<div class="form-group">
    <?= Html::submitButton(
        '<i class="fa fa-save"></i> ' . 
        ($model->isNewRecord ? 'Create Resolution' : 'Update Resolution'), 
        [
            'class' => 'btn btn-submit',
            'id' => 'submit-btn'
        ]
    ) ?>
</div>

<?php ActiveForm::end(); ?>