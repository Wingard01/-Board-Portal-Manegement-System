<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use app\models\Company;

$this->title = 'Resolutions Report';
$this->params['breadcrumbs'][] = $this->title;

// Get company name if company_id is provided
$companyName = null;
if (!empty($model->company_id)) {
    $company = Company::findOne($model->company_id);
    $companyName = $company ? $company->name : null;
}
?>

<div class="reports-resolutions">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><?= Html::encode($this->title) ?></h4>
                    <?php if ($companyName): ?>
                        <span class="badge badge-info">Company: <?= Html::encode($companyName) ?></span>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <!-- Report Filters -->
                    <div class="report-filters mb-4">
                        <?php $form = ActiveForm::begin([
                            'method' => 'get',
                            'action' => ['reports/resolutions'],
                            'options' => ['class' => 'form-horizontal']
                        ]); ?>

                        <?= Html::hiddenInput('company_id', $model->company_id ?? '') ?>

                        <div class="row">
                            <div class="col-md-3">
                                <?= $form->field($model, 'start_date')->input('date', [
                                    'value' => $model->start_date,
                                    'class' => 'form-control'
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'end_date')->input('date', [
                                    'value' => $model->end_date,
                                    'class' => 'form-control'
                                ]) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'resolution_type')->dropDownList(
                                    $model->getResolutionTypes(),
                                    [
                                        'prompt' => 'All Types',
                                        'class' => 'form-control'
                                    ]
                                ) ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'status')->dropDownList(
                                    $model->getStatusOptions(),
                                    [
                                        'prompt' => 'All Statuses',
                                        'class' => 'form-control'
                                    ]
                                ) ?>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <?= Html::submitButton('Generate Report', ['class' => 'btn btn-primary']) ?>
                            <?= Html::a('Reset', ['reports/resolutions', 'company_id' => $model->company_id ?? null], ['class' => 'btn btn-outline-secondary']) ?>
                            
                            <?php if ($dataProvider): ?>
                                <?= Html::a('Export to Excel', ['reports/export-resolutions', 'company_id' => $model->company_id ?? null] + Yii::$app->request->get(), [
                                    'class' => 'btn btn-success',
                                    'target' => '_blank'
                                ]) ?>
                            <?php endif; ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>

                    <!-- Summary Statistics -->
                    <?php if (isset($summary)): ?>
                        <div class="summary-statistics mb-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Summary Statistics</h5>
                                    <div class="row text-center">
                                        <div class="col-md-2 mb-3">
                                            <div class="border rounded p-3 bg-white shadow-sm">
                                                <h3 class="text-primary mb-0"><?= $summary['total_resolutions'] ?></h3>
                                                <small class="text-muted">Total Resolutions</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div class="border rounded p-3 bg-white shadow-sm">
                                                <h3 class="text-success mb-0"><?= $summary['approved_resolutions'] ?></h3>
                                                <small class="text-muted">Approved</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div class="border rounded p-3 bg-white shadow-sm">
                                                <h3 class="text-warning mb-0"><?= $summary['pending_resolutions'] ?></h3>
                                                <small class="text-muted">Pending</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div class="border rounded p-3 bg-white shadow-sm">
                                                <h3 class="text-danger mb-0"><?= $summary['rejected_resolutions'] ?></h3>
                                                <small class="text-muted">Rejected</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div class="border rounded p-3 bg-white shadow-sm">
                                                <h3 class="text-info mb-0"><?= $summary['draft_resolutions'] ?></h3>
                                                <small class="text-muted">Draft</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div class="border rounded p-3 bg-white shadow-sm">
                                                <h3 class="text-secondary mb-0"><?= $summary['average_approval_time'] ?></h3>
                                                <small class="text-muted">Avg Approval (Days)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Report Results -->
                    <?php if (isset($dataProvider)): ?>
                        <div class="report-results">
                            <div class="table-responsive">
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> resolutions',
                                    'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        [
                                            'attribute' => 'resolution_number',
                                            'label' => 'Resolution No.',
                                            'contentOptions' => ['class' => 'font-weight-bold']
                                        ],
                                        [
                                            'attribute' => 'title',
                                            'format' => 'html',
                                            'value' => function($model) {
                                                return Html::a($model['title'], ['resolutions/view', 'id' => $model['id']], [
                                                    'target' => '_blank',
                                                    'title' => 'View Resolution'
                                                ]);
                                            }
                                        ],
                                        [
                                            'attribute' => 'type',
                                            'value' => function($model) {
                                                $types = [
                                                    'board' => 'Board Resolution',
                                                    'shareholder' => 'Shareholder Resolution',
                                                    'special' => 'Special Resolution',
                                                    'ordinary' => 'Ordinary Resolution',
                                                    'committee' => 'Committee Resolution',
                                                ];
                                                return $types[$model['type']] ?? ucfirst($model['type']);
                                            }
                                        ],
                                        [
                                            'attribute' => 'status',
                                            'value' => function($model) {
                                                return ucfirst($model['status']);
                                            },
                                            'contentOptions' => function($model) {
                                                $status = $model['status'];
                                                $classes = [
                                                    'approved' => 'text-success font-weight-bold',
                                                    'pending' => 'text-warning',
                                                    'rejected' => 'text-danger',
                                                    'draft' => 'text-muted',
                                                    'withdrawn' => 'text-secondary'
                                                ];
                                                return ['class' => $classes[$status] ?? 'text-muted'];
                                            }
                                        ],
                                        [
                                            'attribute' => 'created_date',
                                            'label' => 'Created Date'
                                        ],
                                        [
                                            'attribute' => 'approved_date',
                                            'label' => 'Approved Date',
                                            'value' => function($model) {
                                                return $model['approved_date'] === 'N/A' ? 
                                                    '<span class="text-muted">N/A</span>' : 
                                                    $model['approved_date'];
                                            },
                                            'format' => 'raw'
                                        ],
                                        [
                                            'attribute' => 'proposed_by',
                                            'label' => 'Proposed By'
                                        ],
                                        [
                                            'attribute' => 'days_to_approve',
                                            'label' => 'Days to Approve',
                                            'value' => function($model) {
                                                if (empty($model['days_to_approve'])) {
                                                    return '<span class="text-muted">N/A</span>';
                                                }
                                                $days = $model['days_to_approve'];
                                                $class = $days <= 7 ? 'text-success' : ($days <= 30 ? 'text-warning' : 'text-danger');
                                                return "<span class='{$class}'>{$days} days</span>";
                                            },
                                            'format' => 'raw'
                                        ],
                                    ],
                                ]); ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info mt-4">
                            <h5>Welcome to Resolutions Reports</h5>
                            <p>Please select a date range and click <strong>"Generate Report"</strong> to view resolution data.</p>
                            <p><strong>Default Date Range:</strong> <?= date('M 01, Y', strtotime('-1 month')) ?> to <?= date('M t, Y') ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Add some JavaScript for better UX
$this->registerJs(<<<JS
    // Set default dates if empty
    $(document).ready(function() {
        if (!$('#resolutionsreport-start_date').val()) {
            $('#resolutionsreport-start_date').val('<?= date('Y-m-01', strtotime('-1 month')) ?>');
        }
        if (!$('#resolutionsreport-end_date').val()) {
            $('#resolutionsreport-end_date').val('<?= date('Y-m-t') ?>');
        }
    });
JS);
?>