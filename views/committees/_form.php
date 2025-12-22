<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Committees;

/* @var $this yii\web\View */
/* @var $model app\models\Committees */
/* @var $form yii\widgets\ActiveForm */
/* @var $boards array */
/* @var $companyList array */
?>

<?php $form = ActiveForm::begin(['id' => 'committee-form']); ?>

<div class="row">
    <div class="col-md-6">
        <?= $form->field($model, 'company_id')->dropDownList(
            $companyList,
            [
                'prompt' => 'Select Company',
                'id' => 'company-select',
                'class' => 'form-select'
            ]
        )->label('Company') ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'board_id')->dropDownList(
            $boards,
            [
                'prompt' => 'Select Board',
                'id' => 'board-select',
                'class' => 'form-select'
            ]
        ) ?>
    </div>
</div>

<?= $form->field($model, 'name')->textInput([
    'maxlength' => true,
    'placeholder' => 'Enter committee name',
    'class' => 'form-control'
]) ?>

<?= $form->field($model, 'description')->textarea([
    'rows' => 4,
    'placeholder' => 'Enter committee description',
    'class' => 'form-control'
]) ?>

<div class="form-group d-flex">
    <?= Html::submitButton('Save Committee', ['class' => 'btn btn-outline-primary']) ?>
    <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
</div>

<?php ActiveForm::end(); ?>


<?php
$url = Yii::$app->urlManager->createUrl(['committees/get-boards-by-company']);

$js = <<<JS
$(document).ready(function() {
    // Get board_id from URL
    var urlParams = new URLSearchParams(window.location.search);
    var boardIdFromUrl = urlParams.get('board_id');
    
    // If board_id is in URL, we need to auto-select it
    if (boardIdFromUrl) {
        var boardOption = $('#board-select option[value="' + boardIdFromUrl + '"]');
        if (boardOption.length > 0) {
            $('#board-select').val(boardIdFromUrl);

            // Auto-select its company
            $.ajax({
                url: yii.urls.base + '/committees/get-board-company',
                type: 'GET',
                data: {board_id: boardIdFromUrl},
                success: function(companyId) {
                    if (companyId) {
                        $('#company-select').val(companyId);
                    }
                }
            });
        }
    }

    // When company changes → load boards dynamically
    $('#company-select').on('change', function() {
        var companyId = $(this).val();

        if (companyId) {
            $.ajax({
                url: '$url',
                type: 'GET',
                data: {company_id: companyId},
                success: function(response) {
                    $('#board-select').html(response);

                    // Re-select board from URL if exist
                    if (boardIdFromUrl) {
                        $('#board-select').val(boardIdFromUrl);
                    }
                }
            });
        } else {
            $('#board-select').html('<option value="">Select Board</option>');
        }
    });
});
JS;

$this->registerJs($js);
?>