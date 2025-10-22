<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use yii\grid\GridView;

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
        background-color: #f0f4f8;
        color: #1e3a8a;
        margin: 0;
        padding: 0;
    }

    .card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        width: 100%;
        margin-bottom: 2rem;
    }

    .card-body {
        padding: 1.5rem 2rem;
    }

    h3 {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }

    /* Search bar */
    .search-wrapper {
        position: relative;
        flex: 1;
        max-width: 350px;
    }
    .search-wrapper input {
        width: 100%;
        padding: 0.5rem 2.5rem 0.5rem 2.5rem;
        border: 1px solid #ccc;
        border-radius: 6px;
        height: 34px;
    }
    .search-wrapper i {
        position: absolute;
        top: 8px;
        color: #6b7280;
        cursor: pointer;
    }
    .search-wrapper .fa-search {
        left: 10px;
    }
    .search-wrapper .fa-times {
        right: 10px;
        display: none;
    }
    .search-wrapper .fa-times.show {
        display: block;
    }

    /* Buttons */
    .btn {
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        text-decoration: none;
        border: none;
        transition: background-color 0.2s;
    }

    .btn-primary { background-color: #2563eb; color: #fff; }
    .btn-primary:hover { background-color: #1d4ed8; }
    .btn-warning { background-color: #f59e0b; color: #fff; }
    .btn-danger { background-color: #dc2626; color: #fff; }
    .btn-success { background-color: #10b981; color: #fff; }
    .btn-info { background-color: #0ea5e9; color: #fff; }

    /* GridView styling */
    .grid-view table {
        width: 100%;
        border-collapse: collapse;
    }

    .grid-view th, .grid-view td {
        padding: 10px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .grid-view thead th {
        background-color: #3b82f6;
        color: #ffffff !important;
        font-weight: 600;
        text-align: center;
        border-bottom: 2px solid #2563eb;
    }

    .grid-view thead th i {
        margin-right: 0.5rem;
    }

    /* Force white color on all header elements including links and spans */
    .grid-view thead th,
    .grid-view thead th a,
    .grid-view thead th span {
        color: #ffffff !important;
    }

    .grid-view thead th a:hover {
        color: #e0f2fe !important;
    }
      
    .grid-view tbody tr:hover {
        background-color: #e0f2fe;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        border-radius: 4px;
        padding: 0.2rem 0.5rem;
        font-size: 0.8rem;
        color: white;
    }

    .bg-danger { background-color: #dc2626; }
    .bg-primary { background-color: #2563eb; }
    .bg-success { background-color: #10b981; }
    .bg-warning { background-color: #f59e0b; }
    .bg-info { background-color: #0ea5e9; }
    .bg-secondary { background-color: #6b7280; }

</style>
</head>
<body>

<div class="card">
    <div class="card-body">
        <h3><i class="fas fa-file-alt"></i> Documents</h3>

        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:0.8rem; margin-bottom:1rem;">
            <div class="search-wrapper">
                <?php $form = ActiveForm::begin([
                    'method' => 'get',
                    'action' => ['index'],
                    'options' => ['data-pjax' => 1, 'id' => 'search-form'],
                ]); ?>
                    <i id="search-icon" class="fas fa-search" title="Search"></i>
                    <?= $form->field($searchModel, 'globalSearch')->textInput([
                        'id' => 'search-input',
                        'placeholder' => 'Search document...',
                        'autocomplete' => 'off',
                    ])->label(false) ?>
                    <i id="clear-search" class="fas fa-times" title="Clear search"></i>
                <?php ActiveForm::end(); ?>
            </div>

            <div>
                <?= Html::a('<i class="fas fa-upload"></i> Upload Document', ['create'], ['class' => 'btn btn-primary btn-sm']) ?>
            </div>
        </div>

        <?php Pjax::begin(['id' => 'documents-grid', 'timeout' => 5000]); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => null, // Using global search only
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn', 'header' => '<i class="fas fa-hashtag"></i> #'],

                [
                    'attribute' => 'file_name',
                    'label' => '<i class="fas fa-file"></i> File Name',
                    'format' => 'text',
                    'contentOptions' => ['style' => 'max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis'],
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'file_type',
                    'label' => '<i class="fas fa-file-alt"></i> File Type',
                    'format' => 'raw',
                    'encodeLabel' => false,
                    'value' => function ($doc) {
                        $fileType = strtoupper($doc->file_type);
                        $icon = 'fa-file';
                        $color = 'bg-secondary';

                        if (in_array($doc->file_type, ['pdf'])) { $icon='fa-file-pdf'; $color='bg-danger'; }
                        elseif (in_array($doc->file_type, ['doc','docx'])) { $icon='fa-file-word'; $color='bg-primary'; }
                        elseif (in_array($doc->file_type, ['xls','xlsx'])) { $icon='fa-file-excel'; $color='bg-success'; }
                        elseif (in_array($doc->file_type, ['ppt','pptx'])) { $icon='fa-file-powerpoint'; $color='bg-warning'; }
                        elseif (in_array($doc->file_type, ['jpg','jpeg','png','gif'])) { $icon='fa-file-image'; $color='bg-info'; }

                        return "<span class='badge {$color}'><i class='fas {$icon}'></i> {$fileType}</span>";
                    }
                ],
                [
                    'attribute' => 'document_type',
                    'label' => '<i class="fas fa-tag"></i> Document Type',
                    'encodeLabel' => false,
                ],
                [
                    'label' => '<i class="fas fa-calendar-alt"></i> Meeting',
                    'value' => fn($doc) => $doc->meeting ? $doc->meeting->title : '-',
                    'encodeLabel' => false,
                ],
                [
                    'label' => '<i class="fas fa-list"></i> Agenda',
                    'value' => fn($doc) => $doc->agendaItem ? $doc->agendaItem->title : '-',
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'created_at',
                    'label' => '<i class="fas fa-clock"></i> Created At',
                    'format' => ['datetime', 'php:Y-m-d H:i'],
                    'encodeLabel' => false,
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => '<i class="fas fa-cog"></i> Actions',
                    'template' => '{view} {file} {download} {update} {delete}',
                    'buttons' => [
                        'view' => fn($url, $model) => Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'title' => 'View']),
                        'file' => fn($url, $model) => Html::a('<i class="fas fa-file-pdf"></i>', ['view-file', 'id' => $model->id], ['class' => 'btn btn-info btn-sm', 'target' => '_blank', 'title' => 'Open/Read Document']),
                        'download' => fn($url, $model) => Html::a('<i class="fas fa-download"></i>', ['download-file', 'id' => $model->id], ['class' => 'btn btn-success btn-sm', 'title' => 'Download']),
                        'update' => fn($url, $model) => Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm', 'title' => 'Edit']),
                        'delete' => fn($url, $model) => Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data' => ['confirm' => 'Are you sure?', 'method' => 'post'],
                            'title' => 'Delete',
                        ]),
                    ],
                ],
            ],
        ]); ?>

        <?php Pjax::end(); ?>
    </div>
</div>

<script>
const searchInput = document.getElementById('search-input');
const clearIcon = document.getElementById('clear-search');

// Show/hide clear icon based on input value
function toggleClearIcon() {
    if (searchInput.value.length > 0) {
        clearIcon.classList.add('show');
    } else {
        clearIcon.classList.remove('show');
    }
}

// Check on page load if there's already text
toggleClearIcon();

// Listen for input changes
searchInput.addEventListener('input', toggleClearIcon);

// Search icon click handler
document.getElementById('search-icon').addEventListener('click', function() {
    document.getElementById('search-form').submit();
});

// Clear search icon click handler
clearIcon.addEventListener('click', function() {
    searchInput.value = '';
    toggleClearIcon();
    searchInput.form.submit(); // Reset search and reload grid
});

// Optional: Submit on Enter key
searchInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('search-form').submit();
    }
});
</script>
</body>
</html>