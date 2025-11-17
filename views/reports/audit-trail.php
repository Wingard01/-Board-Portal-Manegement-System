<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Audit Trail Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-audit-trail">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-download mr-1"></i> Export PDF', ['export-pdf', 'type' => 'audit-trail'], [
                        'class' => 'btn btn-primary btn-sm',
                        'target' => '_blank'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-file-excel mr-1"></i> Export Excel', ['export-excel', 'type' => 'audit-trail'], [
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
                    'user',
                    'action',
                    'description',
                    'ip_address',
                    [
                        'attribute' => 'timestamp',
                        'format' => 'datetime'
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{details}',
                        'buttons' => [
                            'details' => function($url, $model) {
                                return Html::a('View Details', '#', [
                                    'class' => 'btn btn-xs btn-outline-info',
                                    'onclick' => 'showAuditDetails(' . json_encode($model) . ')'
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
    function showAuditDetails(model) {
        $('#auditModal .modal-body').html(`
            <h5>Audit Record Details</h5>
            <p><strong>User:</strong> ${model.user}</p>
            <p><strong>Action:</strong> ${model.action}</p>
            <p><strong>Description:</strong> ${model.description}</p>
            <p><strong>IP Address:</strong> ${model.ip_address}</p>
            <p><strong>Timestamp:</strong> ${model.timestamp}</p>
            <div class="row mt-3">
                <div class="col-md-6">
                    <h6>Old Values:</h6>
                    <pre class="bg-light p-2">${JSON.stringify(JSON.parse(model.old_values || '{}'), null, 2)}</pre>
                </div>
                <div class="col-md-6">
                    <h6>New Values:</h6>
                    <pre class="bg-light p-2">${JSON.stringify(JSON.parse(model.new_values || '{}'), null, 2)}</pre>
                </div>
            </div>
        `);
        $('#auditModal').modal('show');
    }
JS
);
?>

<!-- Modal for Audit Details -->
<div class="modal fade" id="auditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Trail Details</h5>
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