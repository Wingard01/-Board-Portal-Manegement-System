<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use app\models\Documents;
use app\models\Meetings;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Documents';
$this->params['breadcrumbs'][] = $this->title;

// Get meetings for filter dropdown
// Get meetings for filter dropdown
$meetingsList = ArrayHelper::map(
    Meetings::find()->orderBy(['start_time' => SORT_DESC])->all(),
    'id',
    function($model) {
        // Display just the date from start_time
        return $model->title . ' (' . date('d/m/Y', strtotime($model->start_time)) . ')';
    }
);

$css = <<<CSS
.documents-index .card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.documents-index .card-header {
    background-color: #fff;
    border-bottom: 2px solid #f0f2f5;
    padding: 1.25rem 1.5rem;
}

.documents-index .header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.documents-index .search-form {
    flex-grow: 1;
    max-width: 400px;
}

.documents-index .search-form .input-group {
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.documents-index .search-form .form-control {
    border: none;
    padding: 10px 15px;
    font-size: 0.95rem;
}

.documents-index .search-form .input-group-text {
    background-color: #f9fafb;
    border: none;
    color: #6b7280;
}

.documents-index .btn-create {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 10px 20px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}

.documents-index .btn-create:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.documents-index .meeting-badge {
    background-color: #e3f2fd;
    color: #1a73e8;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 0.8rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.documents-index .document-actions {
    display: flex;
    gap: 5px;
    flex-wrap: nowrap;
}

.documents-index .btn-action {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.documents-index .btn-action:hover {
    transform: translateY(-1px);
}

.documents-index .btn-view {
    background-color: #e8f0fe;
    color: #1a73e8;
    border: 1px solid #d2e3fc;
}

.documents-index .btn-view:hover {
    background-color: #1a73e8;
    color: white;
}

.documents-index .btn-download {
    background-color: #d1fae5;
    color: #10b981;
    border: 1px solid #a7f3d0;
}

.documents-index .btn-download:hover {
    background-color: #10b981;
    color: white;
}

.documents-index .btn-edit {
    background-color: #fef3c7;
    color: #f59e0b;
    border: 1px solid #fde68a;
}

.documents-index .btn-edit:hover {
    background-color: #f59e0b;
    color: white;
}

.documents-index .table {
    margin-bottom: 0;
}

.documents-index .table thead th {
    border-bottom: 2px solid #e5e7eb;
    font-weight: 600;
    color: #374151;
    padding: 12px 15px;
    background-color: #f9fafb;
    white-space: nowrap;
}

.documents-index .table tbody td {
    padding: 12px 15px;
    vertical-align: middle;
    border-color: #f3f4f6;
}

.documents-index .table tbody tr:hover {
    background-color: #f9fafb;
}

.documents-index .document-title {
    font-weight: 500;
    color: #111827;
    margin-bottom: 2px;
}

.documents-index .document-meta {
    font-size: 0.85rem;
    color: #6b7280;
}

.documents-index .document-meta i {
    width: 16px;
    text-align: center;
    margin-right: 2px;
}

.documents-index .badge {
    padding: 4px 8px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 6px;
}

.documents-index .badge-draft {
    background-color: #f3f4f6;
    color: #6b7280;
}

.documents-index .badge-published {
    background-color: #d1fae5;
    color: #065f46;
}

.documents-index .badge-archived {
    background-color: #f3e8ff;
    color: #6b21a8;
}

.documents-index .badge-approved {
    background-color: #dbeafe;
    color: #1e40af;
}

.documents-index .badge-under-review {
    background-color: #fef3c7;
    color: #92400e;
}

.documents-index .empty-state {
    text-align: center;
    padding: 60px 20px;
}

.documents-index .empty-state i {
    font-size: 4rem;
    color: #e5e7eb;
    margin-bottom: 20px;
}

.documents-index .empty-state h4 {
    color: #6b7280;
    font-weight: 500;
    margin-bottom: 10px;
}

.documents-index .empty-state p {
    color: #9ca3af;
    margin-bottom: 30px;
}

.documents-index .filters-row {
    background-color: #f9fafb;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.documents-index .filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.documents-index .filter-label {
    font-weight: 500;
    color: #374151;
    min-width: 120px;
}

.documents-index .filter-control {
    flex: 1;
    max-width: 300px;
}

.documents-index .pagination-wrapper {
    background-color: #fff;
    padding: 15px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.documents-index .summary {
    color: #6b7280;
    font-size: 0.9rem;
}

.documents-index .export-actions {
    display: flex;
    gap: 10px;
}

.documents-index .btn-export {
    background-color: #fff;
    border: 1px solid #d1d5db;
    color: #374151;
    font-size: 0.85rem;
    padding: 6px 12px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}

.documents-index .btn-export:hover {
    background-color: #f9fafb;
    border-color: #9ca3af;
}

@media (max-width: 768px) {
    .documents-index .header-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .documents-index .search-form {
        max-width: 100%;
    }
    
    .documents-index .btn-create {
        width: 100%;
        justify-content: center;
    }
    
    .documents-index .filters-row {
        padding: 10px;
    }
    
    .documents-index .filter-group {
        flex-direction: column;
        align-items: stretch;
    }
    
    .documents-index .filter-label {
        min-width: auto;
        margin-bottom: 5px;
    }
    
    .documents-index .filter-control {
        max-width: 100%;
    }
    
    .documents-index .table-responsive {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }
    
    .documents-index .pagination-wrapper {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .documents-index .export-actions {
        justify-content: center;
    }
}
CSS;

$this->registerCss($css);
?>

<div class="documents-index">
    <div class="card">
        <div class="card-header">
            <div class="header-actions">
                <div class="search-form">
                    <?php echo Html::beginForm(['index'], 'get', ['class' => 'd-flex']); ?>
                    <div class="input-group">
                        <?php echo Html::textInput('DocumentsSearch[globalSearch]', 
                            $searchModel->globalSearch ?? '', 
                            ['class' => 'form-control', 'placeholder' => 'Search documents...']
                        ); ?>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <?php echo Html::endForm(); ?>
                </div>
                
                <?= Html::a('<i class="fas fa-plus me-2"></i> Upload Document', ['create'], [
                    'class' => 'btn btn-create'
                ]) ?>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Filters -->
            <div class="filters-row">
                <div class="row">
                    <div class="col-md-4">
                        <div class="filter-group">
                            <label class="filter-label">Meeting:</label>
                            <div class="filter-control">
                                <?= Html::dropDownList('meeting_id', Yii::$app->request->get('meeting_id'), 
                                    ['' => 'All Meetings'] + $meetingsList,
                                    ['class' => 'form-select form-select-sm', 'id' => 'meeting-filter']
                                ) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="filter-group">
                            <label class="filter-label">Status:</label>
                            <div class="filter-control">
                                <?= Html::dropDownList('status', Yii::$app->request->get('status'), 
                                    ['' => 'All Statuses'] + Documents::getStatuses(),
                                    ['class' => 'form-select form-select-sm', 'id' => 'status-filter']
                                ) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="filter-group">
                            <label class="filter-label">Category:</label>
                            <div class="filter-control">
                                <?= Html::dropDownList('category', Yii::$app->request->get('category'), 
                                    ['' => 'All Categories'] + Documents::getCategoryOptions(),
                                    ['class' => 'form-select form-select-sm', 'id' => 'category-filter']
                                ) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php Pjax::begin(['id' => 'documents-pjax', 'timeout' => 5000]); ?>
            
            <?php if ($dataProvider->getTotalCount() > 0): ?>
                <div class="table-responsive">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'layout' => "{items}\n{pager}",
                        'tableOptions' => ['class' => 'table table-hover'],
                        'columns' => [
                            [
                                'attribute' => 'document_number',
                                'header' => 'Doc #',
                                'headerOptions' => ['width' => '120px'],
                                'contentOptions' => ['style' => 'font-family: monospace;'],
                            ],
                            [
                                'attribute' => 'title',
                                'format' => 'raw',
                                'value' => function($model) {
                                    $title = Html::tag('div', Html::encode($model->title), [
                                        'class' => 'document-title'
                                    ]);
                                    
                                    $meta = [];
                                    
                                    // Category
                                    $meta[] = '<i class="fas fa-folder"></i>' . Html::encode($model->category);
                                    
                                    // File info
                                    if ($model->file_type) {
                                        $meta[] = '<i class="fas fa-file"></i>' . strtoupper($model->file_type);
                                    }
                                    
                                    // Meeting badge if exists
                                    if ($model->meeting_id) {
                                        $meetingBadge = Html::a(
                                            '<i class="fas fa-calendar-alt"></i>' . 
                                            ($model->meeting->title ?? 'Meeting'),
                                            ['meetings/view', 'id' => $model->meeting_id],
                                            ['class' => 'meeting-badge', 'title' => 'View Meeting']
                                        );
                                        $meta[] = $meetingBadge;
                                    }
                                    
                                    $metaHtml = Html::tag('div', implode(' · ', $meta), [
                                        'class' => 'document-meta'
                                    ]);
                                    
                                    return $title . $metaHtml;
                                }
                            ],
                            [
                                'attribute' => 'status',
                                'headerOptions' => ['width' => '120px'],
                                'contentOptions' => ['class' => 'text-center'],
                                'format' => 'raw',
                                'value' => function($model) {
                                    $statusClasses = [
                                        Documents::STATUS_DRAFT => 'badge-draft',
                                        Documents::STATUS_PUBLISHED => 'badge-published',
                                        Documents::STATUS_ARCHIVED => 'badge-archived',
                                        Documents::STATUS_APPROVED => 'badge-approved',
                                        Documents::STATUS_UNDER_REVIEW => 'badge-under-review',
                                    ];
                                    
                                    $class = $statusClasses[$model->status] ?? 'badge-secondary';
                                    
                                    return Html::tag('span', Html::encode($model->getStatusLabel()), [
                                        'class' => 'badge ' . $class
                                    ]);
                                }
                            ],
                            [
                                'attribute' => 'created_at',
                                'headerOptions' => ['width' => '150px'],
                                'format' => 'datetime',
                                'contentOptions' => ['style' => 'white-space: nowrap;'],
                            ],
                            [
                                'header' => 'Actions',
                                'headerOptions' => ['width' => '120px', 'class' => 'text-center'],
                                'contentOptions' => ['class' => 'text-center'],
                                'format' => 'raw',
                                'value' => function($model) {
                                    $actions = [];
                                    
                                    // View action
                                    $actions[] = Html::a('<i class="fas fa-eye"></i>', 
                                        ['view', 'id' => $model->id], 
                                        [
                                            'class' => 'btn btn-action btn-view',
                                            'title' => 'View Details',
                                            'data-pjax' => '0'
                                        ]
                                    );
                                    
                                    // Download action
                                    if ($model->file_path) {
                                        $actions[] = Html::a('<i class="fas fa-download"></i>', 
                                            ['download', 'id' => $model->id], 
                                            [
                                                'class' => 'btn btn-action btn-download',
                                                'title' => 'Download',
                                                'data-pjax' => '0'
                                            ]
                                        );
                                    }
                                    
                                    // Edit action
                                    if (Yii::$app->user->can('updateDocument', ['document' => $model])) {
                                        $actions[] = Html::a('<i class="fas fa-edit"></i>', 
                                            ['update', 'id' => $model->id], 
                                            [
                                                'class' => 'btn btn-action btn-edit',
                                                'title' => 'Edit',
                                                'data-pjax' => '0'
                                            ]
                                        );
                                    }
                                    
                                    return Html::tag('div', implode('', $actions), [
                                        'class' => 'document-actions'
                                    ]);
                                }
                            ],
                        ],
                    ]); ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-file-alt"></i>
                    <h4>No documents found</h4>
                    <p>Upload your first document or adjust your search filters</p>
                    <?= Html::a('<i class="fas fa-plus me-2"></i> Upload Document', ['create'], [
                        'class' => 'btn btn-create'
                    ]) ?>
                </div>
            <?php endif; ?>
            
            <?php Pjax::end(); ?>
        </div>
        
        <?php if ($dataProvider->getTotalCount() > 0): ?>
        <div class="pagination-wrapper">
            <div class="summary">
                Showing <?= $dataProvider->getCount() ?> of <?= $dataProvider->getTotalCount() ?> documents
            </div>
            
            <div class="export-actions">
                <?= Html::a('<i class="fas fa-file-excel me-1"></i> Excel', 
                    ['export', 'format' => 'xlsx'] + Yii::$app->request->queryParams, 
                    ['class' => 'btn btn-export', 'target' => '_blank']
                ) ?>
                <?= Html::a('<i class="fas fa-file-pdf me-1"></i> PDF', 
                    ['export', 'format' => 'pdf'] + Yii::$app->request->queryParams, 
                    ['class' => 'btn btn-export', 'target' => '_blank']
                ) ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$js = <<<JS
$(document).ready(function() {
    // Apply filters when selection changes
    $('#meeting-filter, #status-filter, #category-filter').on('change', function() {
        const meetingId = $('#meeting-filter').val();
        const status = $('#status-filter').val();
        const category = $('#category-filter').val();
        
        const params = {};
        if (meetingId) params.meeting_id = meetingId;
        if (status) params.status = status;
        if (category) params.category = category;
        
        // Update URL and reload via PJAX
        $.pjax.reload({
            container: '#documents-pjax',
            url: window.location.pathname + '?' + $.param(params),
            replace: false
        });
    });

    // Clear all filters
    $('#clear-filters').on('click', function() {
        $('#meeting-filter, #status-filter, #category-filter').val('');
        
        $.pjax.reload({
            container: '#documents-pjax',
            url: window.location.pathname,
            replace: false
        });
    });

    // Auto-submit search on enter
    $('input[name="DocumentsSearch[globalSearch]"]').on('keyup', function(e) {
        if (e.keyCode === 13) {
            $(this).closest('form').submit();
        }
    });
});
JS;

$this->registerJs($js);
?>