<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Documents;

$this->title = 'Documents';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.documents-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.documents-index .fa-file-alt {
    color: rgb(10, 12, 14);
    font-size: 0.85rem;
}

/* Buttons */
.documents-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.documents-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Make button icons white */
.documents-index .btn.btn-primary i {
    color: #fff !important;
}

/* Action icons */
.documents-index .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.documents-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Align header icons properly */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

td {
    padding-left: 1.35rem !important;
}

/* Search bar */
.search-wrapper {
    position: relative;
    max-width: 300px;
}
.search-wrapper input {
    width: 100%;
    padding: 4px 32px 4px 28px;
    border-radius: 6px;
    border: 1px solid #ccc;
    height: 32px;
}
.search-wrapper .fa-search {
    position: absolute;
    top: 50%;
    left: 8px;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
}
.search-wrapper .fa-times {
    position: absolute;
    top: 50%;
    right: 8px;
    transform: translateY(-50%);
    color: #6c757d;
    cursor: pointer;
    display: none;
}
.search-wrapper .fa-times.show {
    display: block;
}
.search-wrapper input::placeholder {
    color: #6c757d !important;
    opacity: 1 !important;
}

/* Shadow card wrapper */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}

.badge {
    padding: 3px 7px;
    font-size: 0.75rem;
    font-weight: 600;
}
CSS;
$this->registerCss($css);
?>

<div class="documents-index shadow-card">

    <!-- Title row -->
    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-file-alt"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
    </div>

    <!-- Search + Upload row -->
    <div class="row mb-2 align-items-center">
        <!-- Search input -->
        <div class="col-md-4">
            <div class="search-wrapper">
                <?php \yii\widgets\ActiveForm::begin([
                    'method' => 'get',
                    'action' => ['index'],
                    'options' => ['data-pjax' => 1, 'id' => 'search-form'],
                ]); ?>
                <i class="fas fa-search"></i>
                <?= Html::activeTextInput($searchModel, 'globalSearch', [
                    'class' => 'form-control',
                    'placeholder' => 'Search documents...',
                    'autocomplete' => 'off',
                    'id' => 'search-input'
                ]) ?>
                <i class="fas fa-times" id="clear-search"></i>
                <?php \yii\widgets\ActiveForm::end(); ?>
            </div>
        </div>

        <!-- Upload button -->
        <div class="col-md-4 offset-md-4 text-right">
            <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Upload Document', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php Pjax::begin(['id' => 'documents-grid']); ?>

    <div class="table table-responsive mt-2">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => null,
            'tableOptions' => ['class' => 'table table-striped'],
            'summary' => false,
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'document_number',
                    'header' => '<div class="th-flex"><i class="fas fa-hashtag"></i> Doc #</div>',
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'title',
                    'header' => '<div class="th-flex"><i class="fas fa-file"></i> Title</div>',
                    'encodeLabel' => false,
                    'value' => function($model) {
                        return Html::a(Html::encode($model->title), ['view', 'id' => $model->id]);
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'category',
                    'header' => '<div class="th-flex"><i class="fas fa-folder"></i> Category</div>',
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'document_type',
                    'header' => '<div class="th-flex"><i class="fas fa-tag"></i> Type</div>',
                    'encodeLabel' => false,
                ],
                [
                    'label' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Meeting</div>',
                    'value' => fn($doc) => $doc->meeting ? $doc->meeting->title : '-',
                    'encodeLabel' => false,
                ],
                [
                    'attribute' => 'status',
                    'header' => '<div class="th-flex"><i class="fas fa-info-circle"></i> Status</div>',
                    'encodeLabel' => false,
                    'value' => function($model) {
                        $badges = [
                            Documents::STATUS_DRAFT => 'badge-secondary',
                            Documents::STATUS_UNDER_REVIEW => 'badge-info',
                            Documents::STATUS_APPROVED => 'badge-success',
                            Documents::STATUS_PUBLISHED => 'badge-primary',
                            Documents::STATUS_ARCHIVED => 'badge-dark',
                        ];
                        $class = $badges[$model->status] ?? 'badge-secondary';
                        return '<span class="badge ' . $class . '">' . Html::encode($model->getStatusLabel()) . '</span>';
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'version',
                    'header' => '<div class="th-flex"><i class="fas fa-code-branch"></i> Ver</div>',
                    'encodeLabel' => false,
                    'value' => function($model) {
                        $version = Html::encode($model->version);
                        if ($model->is_latest_version) {
                            $version .= ' <span class="badge badge-success">Latest</span>';
                        }
                        return $version;
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'created_at',
                    'header' => '<div class="th-flex"><i class="fas fa-clock"></i> Created</div>',
                    'format' => ['datetime', 'php:Y-m-d H:i'],
                    'encodeLabel' => false,
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {download} {update} {delete}',
                    'buttons' => [
                        'view' => fn($url, $model) => Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                            'class' => 'action-icon',
                            'title' => 'View'
                        ]),
                        'download' => fn($url, $model) => Html::a(
                            '<i class="fas fa-download"></i>',
                            ['download', 'id' => $model->id],
                            [
                                'class' => 'action-icon',
                                'title' => 'Download',
                                'data-pjax' => '0'
                            ]
                        ),
                        'update' => fn($url, $model) => Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                            'class' => 'action-icon',
                            'title' => 'Edit'
                        ]),
                        'delete' => fn($url, $model) => Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                            'class' => 'action-icon',
                            'data' => ['confirm' => 'Are you sure?', 'method' => 'post'],
                            'title' => 'Delete'
                        ]),
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>

    <?php Pjax::end(); ?>
</div>

<script>
const searchInput = document.getElementById('search-input');
const clearIcon = document.getElementById('clear-search');

function toggleClearIcon() {
    if (searchInput.value.length > 0) clearIcon.classList.add('show');
    else clearIcon.classList.remove('show');
}
toggleClearIcon();

searchInput.addEventListener('input', toggleClearIcon);
clearIcon.addEventListener('click', function () {
    searchInput.value = '';
    toggleClearIcon();
    document.getElementById('search-form').submit();
});
searchInput.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('search-form').submit();
    }
});
</script>