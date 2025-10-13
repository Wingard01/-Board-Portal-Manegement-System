<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Documents';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= Html::encode($this->title) ?></title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8fafc;
    color: #1e3a8a;
    margin: 0;
    padding: 0;
}

h3 {
    margin: 1rem 1rem 1rem 2rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: none;
    width: 95%;
    margin: 2rem auto;
}

.card-body {
    padding: 1.5rem 2rem;
}

.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
}

.table thead {
    background-color: #3b82f6;
    color: #ffffff;
}

.table th, .table td {
    padding: 0.75rem 1rem;
    text-align: left;
    border-bottom: 1px solid #dbeafe;
}

.table tbody tr:hover {
    background-color: #e0f2fe;
}

.btn {
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    text-decoration: none;
    transition: background-color 0.2s, transform 0.1s;
}

.btn-primary { background-color: #2563eb; color: #ffffff; border: none; }
.btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }

.btn-success { background-color: #16a34a; color: #ffffff; border: none; }
.btn-success:hover { background-color: #15803d; transform: translateY(-1px); }

a { color: #2563eb; text-decoration: none; }
a:hover { text-decoration: underline; }

/* Search bar */
.search-bar {
    margin-bottom: 1rem;
    max-width: 350px;
    position: relative;
}

.input-group {
    display: flex;
    align-items: stretch;
    position: relative;
}

.form-outline {
    flex: 1;
    position: relative;
}

.form-control {
    border: 1px solid #ccc;
    border-radius: 6px 0 0 6px;
    padding: 0.45rem 2rem 0.45rem 0.6rem; /* reserve space for "×" */
    height: 38px;
    font-size: 0.95rem;
    width: 100%;
    transition: all 0.2s;
}

.form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 1px #2563eb;
    outline: none;
}

.btn.btn-primary {
    border-radius: 0 6px 6px 0;
    height: 38px;
}

/* Clear button inside input */
.clear-btn {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    font-size: 16px;
    cursor: pointer;
    color: #c0c0c0;
    pointer-events: auto; /* always clickable */
    transition: color 0.2s;
}

.clear-btn.active {
    color: #2563eb;
}
</style>
</head>
<body>

<div class="card">
    <div class="card-body">
        <h3><i class="fas fa-file-alt"></i> Documents</h3>

        <p>
            <?= Html::a('<i class="fas fa-upload"></i> Upload Document', ['create'], ['class' => 'btn btn-success']) ?>
        </p>

        <?php Pjax::begin(['id' => 'documents-pjax', 'timeout' => 5000]); ?>

        <!-- Search bar -->
        <div class="search-bar">
            <?php $form = ActiveForm::begin([
                'method' => 'post',
                'action' => ['index'],
                'options' => ['data-pjax' => 1],
            ]); ?>
            <div class="input-group">
                <div class="form-outline">
                    <?= $form->field($searchModel, 'globalSearch')->textInput([
                        'id' => 'search-input',
                        'class' => 'form-control',
                        'placeholder' => 'Search document...',
                        'autocomplete' => 'off',
                    ])->label(false) ?>
                    <button type="button" id="clear-search" class="clear-btn">&times;</button>
                </div>
                <button id="search-button" type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <?php ActiveForm::end(); ?>
        </div>

        <!-- Table -->
        <div style="overflow-x:auto;">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>File Name</th>
                        <th>Type</th>
                        <th>Meeting</th>
                        <th>Agenda</th>
                        <th>Uploader</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataProvider->getModels() as $index => $doc): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::encode($doc->file_name) ?></td>
                            <td><?= Html::encode($doc->document_type) ?></td>
                            <td><?= $doc->meeting ? Html::encode($doc->meeting->title) : '-' ?></td>
                            <td><?= $doc->agendaItem ? Html::encode($doc->agendaItem->title) : '-' ?></td>
                            <td><?= $doc->uploader ? Html::encode($doc->uploader->username) : '-' ?></td>
                            <td><?= Yii::$app->formatter->asDatetime($doc->created_at, 'php:Y-m-d H:i') ?></td>
                            <td>
                                <?= Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $doc->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $doc->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= Html::a('<i class="fas fa-download"></i>', [$doc->file_path], ['class' => 'btn btn-sm btn-success', 'target' => '_blank']) ?>
                                <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $doc->id], ['class' => 'btn btn-sm btn-danger','data'=>['confirm'=>'Are you sure?','method'=>'post']]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem;">
            <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
        </div>

        <?php Pjax::end(); ?>
    </div>
</div>

<!-- Live search + clear button -->
<?php
$script = <<< JS
function updateClearButton() {
    var inputVal = $('#search-input').val();
    if (inputVal.length > 0) {
        $('#clear-search').addClass('active');
    } else {
        $('#clear-search').removeClass('active');
    }
}

// Run on page load
updateClearButton();

// Use delegated events to handle Pjax reloads
$(document).on('input keyup', '#search-input', function() {
    updateClearButton();
    $.pjax.reload({
        container:'#documents-pjax',
        url: window.location.href,
        data: { 'DocumentsSearch[globalSearch]': $(this).val() },
        timeout: 1000
    });
});

$(document).on('click', '#clear-search', function() {
    $('#search-input').val('').focus();
    updateClearButton();
    $.pjax.reload({
        container:'#documents-pjax',
        url: window.location.href,
        data: { 'DocumentsSearch[globalSearch]': '' },
        timeout: 1000
    });
});
JS;
$this->registerJs($script);
?>
</body>
</html>





