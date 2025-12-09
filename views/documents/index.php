<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Documents';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
/* Page Title */
.documents-index h4 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.documents-index .fa-file-alt {
    color: #1a73e8;
    font-size: 1.4rem;
}

/* Shadow Card */
.shadow-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    padding: 1.5rem;
}

/* Search */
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
}
.search-wrapper .fa-search {
    position: absolute;
    top: 50%; left: 14px;
    transform: translateY(-50%);
    color: #9ca3af;
}
.search-wrapper .fa-times {
    position: absolute;
    top: 50%; right: 14px;
    transform: translateY(-50%);
    color: #9ca3af;
    cursor: pointer;
    display: none;
}
.search-wrapper .fa-times.show { display: block; }

/* Upload Button */
.documents-index .btn-primary {
    background-color: #1a73e8;
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 6px;
}

/* Table */
.table-responsive { border-radius: 6px; overflow: hidden; }
.table thead th {
    background-color: #f9fafb;
    font-weight: 600;
}
.action-icon {
    color: #6b7280;
    font-size: 1.1rem;
    margin: 0 4px;
}
.action-icon:hover { color: #1a73e8; }

.badge {
    padding: 4px 8px;
    font-size: 0.85rem;
    font-weight: 600;
}
CSS;

$this->registerCss($css);
?>

<div class="documents-index shadow-card">

    <div class="mb-4">
        <h4><i class="fa fa-file-alt"></i> <?= Html::encode($this->title) ?></h4>
    </div>

    <div class="row mb-4 align-items-center">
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
                    'id' => 'search-input'
                ]) ?>

                <i class="fas fa-times" id="clear-search"></i>

                <?php \yii\widgets\ActiveForm::end(); ?>
            </div>
        </div>

        <div class="col-md-6 text-right">
            <?= Html::a('<i class="fa fa-plus"></i> Upload Document', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php Pjax::begin(['id' => 'documents-grid']); ?>
    <div class="table-responsive">

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'summary' => false,
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'document_number',

                [
                    'attribute' => 'title',
                    'value' => fn($m) => Html::a(Html::encode($m->title), ['view', 'id' => $m->id]),
                    'format' => 'raw'
                ],

                'category',
                'document_type',

                [
                    'label' => 'Meeting',
                    'value' => fn($d) => $d->meeting ? Html::encode($d->meeting->title) : '-',
                ],

                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function($m) {
                        $badges = [
                            Documents::STATUS_DRAFT => 'badge-secondary',
                            Documents::STATUS_UNDER_REVIEW => 'badge-info',
                            Documents::STATUS_APPROVED => 'badge-success',
                            Documents::STATUS_PUBLISHED => 'badge-primary',
                            Documents::STATUS_ARCHIVED => 'badge-dark',
                        ];
                        $class = $badges[$m->status] ?? 'badge-secondary';
                        return "<span class='badge $class'>{$m->getStatusLabel()}</span>";
                    }
                ],

                'version',

                [
                    'attribute' => 'created_at',
                    'format' => ['datetime', 'php:Y-m-d H:i'],
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete} {download}',
                    'buttons' => [
                        'download' => function($url, $model) {
                            if ($model->file_path) {
                                return Html::a('<i class="fa fa-download"></i>', ['download', 'id' => $model->id], [
                                    'title' => 'Download',
                                    'data-pjax' => '0',
                                    'class' => 'action-icon'
                                ]);
                            }
                            return '';
                        },
                    ],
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
    clearIcon.classList.toggle('show', searchInput.value.length > 0);
}
toggleClearIcon();
searchInput.addEventListener('input', toggleClearIcon);
clearIcon.addEventListener('click', () => {
    searchInput.value = '';
    toggleClearIcon();
    document.getElementById('search-form').submit();
});
</script>
