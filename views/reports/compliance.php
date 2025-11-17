<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Compliance Status Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-compliance">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-download mr-1"></i> Export PDF', ['export-pdf', 'type' => 'compliance'], [
                        'class' => 'btn btn-primary btn-sm',
                        'target' => '_blank'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-file-excel mr-1"></i> Export Excel', ['export-excel', 'type' => 'compliance'], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'requirement',
                    [
                        'attribute' => 'due_date',
                        'format' => 'date',
                        'content' => function($model) {
                            $today = date('Y-m-d');
                            $dueDate = $model['due_date'];
                            $class = $dueDate < $today && $model['status'] !== 'completed' ? 'text-danger font-weight-bold' : '';
                            return '<span class="' . $class . '">' . Yii::$app->formatter->asDate($dueDate) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'status',
                        'content' => function($model) {
                            $statusColors = [
                                'completed' => 'success',
                                'in_progress' => 'info',
                                'pending' => 'warning',
                                'overdue' => 'danger'
                            ];
                            $color = $statusColors[$model['status']] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . ucfirst($model['status']) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    'responsible',
                    'last_review:date',
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('Details', '#', [
                                    'class' => 'btn btn-xs btn-outline-primary',
                                    'onclick' => 'showComplianceDetails(' . json_encode($model) . ')'
                                ]);
                            }
                        ]
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    function showComplianceDetails(model) {
        $('#complianceModal .modal-body').html(`
            <h5>${model.requirement}</h5>
            <p><strong>Due Date:</strong> ${model.due_date}</p>
            <p><strong>Status:</strong> ${model.status}</p>
            <p><strong>Responsible:</strong> ${model.responsible}</p>
            <p><strong>Last Review:</strong> ${model.last_review}</p>
        `);
        $('#complianceModal').modal('show');
    }
JS
);
?>

<!-- Modal for Compliance Details -->
<div class="modal fade" id="complianceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Compliance Requirement Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>