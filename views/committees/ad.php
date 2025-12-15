<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Committees */
/* @var $boards array */
/* @var $companyList array */

$this->title = 'Add Committee';
?>

<style>
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 20px;
    position: relative;
}
.double-line::after {
    content: '';
    display: block;
    width: 100%;
    border-top: 2px solid #1a73e8;
    position: absolute;
    top: 3px;
    left: 0;
}
.form-header {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Make all form labels bold */
label {
    font-weight: 700;
    color: #4b4a4aff;
}

.form-header i { 
    font-size: 1.1rem; 
    color: rgb(10, 12, 14); 
}
.icon-circle {
    background-color: #fff;
    border: 2px solid #000;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
}
.icon-circle i { 
    font-size: 10px; 
    color: #000; 
}
.form-control:not(textarea),
.form-select { 
    height: 32px !important; 
    padding: 4px 8px !important; 
    font-size: 0.9rem; 
}
textarea.form-control { 
    height: auto !important; 
    min-height: 100px; 
}
.form-group.d-flex { 
    justify-content: flex-start; 
    gap: 8px; 
}
.form-group.d-flex .btn { 
    width: 140px; 
    text-align: center; 
}
::placeholder { 
    color: #6c757d !important; 
    opacity: 1 !important; 
}
::-webkit-input-placeholder { 
    color:#6c757d !important; 
}
:-ms-input-placeholder { 
    color: #6c757d !important; 
}
::-ms-input-placeholder { 
    color: #6c757d !important; 
}
</style>

<div class="committee-ad">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-plus"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Info box for clarification -->
            <div class="alert alert-info" style="padding: 10px 15px; margin-bottom: 15px; font-size: 0.9rem;">
                <i class="fa fa-info-circle"></i> 
                <strong>Note:</strong> Committee will be created and you'll return to committees list.
            </div>

            <!-- Render the shared _form.php -->
            <?= $this->render('_form', [
                'model' => $model,
                'boards' => $boards,
                'companyList' => $companyList,
            ]) ?>

        </div>
    </div>
</div>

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