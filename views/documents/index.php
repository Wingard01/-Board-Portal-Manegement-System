<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Documents;

$this->title = 'Documents';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
/* Page Title */
.documents-index h4 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.documents-index .fa-file-alt {
    color: #1a73e8;
    font-size: 1.4rem;
}

/* Shadow Card Wrapper */
.shadow-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    padding: 1.5rem;
}

/* Search Wrapper */
.search-wrapper {
    position: relative;
    max-width: 350px;
}
.search-wrapper input {
    width: 100%;
    height: 42px;
    padding: 8px 40px 8px 40px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    font-size: 0.95rem;
    transition: all 0.2s ease;
}
.search-wrapper input:focus {
    border-color: #1a73e8;
    box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.1);
    outline: none;
}
.search-wrapper .fa-search {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #9ca3af;
    pointer-events: none;
    font-size: 0.95rem;
}
.search-wrapper .fa-times {
    position: absolute;
    top: 50%;
    right: 14px;
    transform: translateY(-50%);
    color: #9ca3af;
    cursor: pointer;
    display: none;
    font-size: 0.95rem;
    transition: color 0.2s ease;
}
.search-wrapper .fa-times:hover {
    color: #374151;
}
.search-wrapper .fa-times.show {
    display: block;
}
.search-wrapper input::placeholder {
    color: #9ca3af;
    opacity: 1;
}

/* Primary Button (Upload) */
.documents-index .btn-primary {
    background-color: #1a73e8;
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    min-width: 180px;
    justify-content: center;
}
.documents-index .btn-primary:hover {
    background-color: #1557b0;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(26, 115, 232, 0.2);
}
.documents-index .btn-primary i {
    color: #fff;
    font-size: 0.9rem;
}

/* Table Styling */
.table-responsive {
    border-radius: 6px;
    overflow: hidden;
}
.table {
    margin-bottom: 0;
    font-size: 0.9rem;
}
.table thead th {
    background-color: #f9fafb;
    color: #374151;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e5e7eb;
    padding: 12px 16px;
}
.table tbody td {
    padding: 14px 16px;
    color: #374151;
    vertical-align: middle;
    border-bottom: 1px solid #f3f4f6;
}
.table tbody tr {
    transition: background-color 0.15s ease;
}
.table tbody tr:hover {
    background-color: #f9fafb;
}

/* Table Header Icons */
.th-flex {
    display: flex;
    align-items: center;
    gap: 6px;
}
.th-flex i {
    color: #6b7280;
    font-size: 0.8rem;
}

/* Action Icons */
.action-icon {
    color: #6b7280;
    font-size: 1.1rem;
    margin: 0 4px;
    padding: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    border-radius: 4px;
}
.action-icon:hover {
    color: #1a73e8;
    background-color: #f0f7ff;
}
.action-icon.text-danger:hover {
    color: #dc2626 !important;
    background-color: #fef2f2;
}

/* Status Badges */
.badge {
    padding: 4px 10px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 4px;
    letter-spacing: 0.3px;
}
.badge-secondary {
    background-color: #f3f4f6;
    color: #374151;
}
.badge-info {
    background-color: #dbeafe;
    color: #1e40af;
}
.badge-success {
    background-color: #d1fae5;
    color: #065f46;
}
.badge-primary {
    background-color: #e0f2fe;
    color: #0c4a6e;
}
.badge-dark {
    background-color: #e5e7eb;
    color: #1f2937;
}

/* Document Title Link */
.table a {
    color: #1a73e8;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
}
.table a:hover {
    color: #1557b0;
    text-decoration: underline;
}

/* Pagination */
.pagination {
    margin-top: 1.5rem;
}
.pagination .page-link {
    color: #374151;
    border: 1px solid #d1d5db;
    padding: 8px 14px;
    margin: 0 3px;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.2s ease;
}
.pagination .page-link:hover {
    background-color: #f9fafb;
    border-color: #1a73e8;
    color: #1a73e8;
}
.pagination .page-item.active .page-link {
    background-color: #1a73e8;
    border-color: #1a73e8;
    color: #fff;
}

/* Spacing adjustments */
.mb-3 {
    margin-bottom: 1.5rem;
}
.mb-4 {
    margin-bottom: 2rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .shadow-card {
        padding: 1rem;
    }
    .documents-index h4 {
        font-size: 1.25rem;
    }
    .search-wrapper {
        max-width: 100%;
        margin-bottom: 1rem;
    }
    .btn-primary {
        width: 100%;
    }
}
CSS;
$this->registerCss($css);
?>

<div class="documents-index shadow-card">

    <!-- Title -->
    <div class="mb-4">
        <h4>
            <i class="fa fa-file-alt"></i>
            <?= Html::encode($this->title) ?>
        </h4>
    </div>

    <!-- Search + Upload row -->
    <div class="row mb-4 align-items-center">
        <!-- Search input -->
        <div class="col-md-6">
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
        <div class="col-md-6 text-right">
            <?= Html::a('<i class="fa fa-plus"></i> Upload Document', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php Pjax::begin(['id' => 'documents-grid']); ?>

    <div class="table-responsive">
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
                            'class' => 'action-icon text-danger',
                            'data' => ['confirm' => 'Are you sure you want to delete this document?', 'method' => 'post'],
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
    if (searchInput.value.length > 0) {
        clearIcon.classList.add('show');
    } else {
        clearIcon.classList.remove('show');
    }
}

// Initialize on page load
toggleClearIcon();

// Show/hide clear icon on input
searchInput.addEventListener('input', toggleClearIcon);

// Clear search on click
clearIcon.addEventListener('click', function () {
    searchInput.value = '';
    toggleClearIcon();
    document.getElementById('search-form').submit();
});

// Submit on Enter key
searchInput.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('search-form').submit();
    }
});
</script>