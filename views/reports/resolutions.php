<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use app\models\Company;

$this->title = 'Resolutions Report';
$this->params['breadcrumbs'][] = $this->title;

// ✅ Fetch company name if company_id is provided
$companyName = null;
if (!empty($model->company_id)) {
    $company = Company::findOne($model->company_id);
    $companyName = $company ? $company->name : null;
}
?>

<div class="report-resolutions">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <!-- ✅ Card Header -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><?= Html::encode($this->title) ?></h4>
                    <?php if ($companyName): ?>
                        <span class="badge badge-info">Company: <?= Html::encode($companyName) ?></span>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <!-- 🔹 Report Filters -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <?php $form = ActiveForm::begin([
                                'method' => 'get', 
                                'options' => ['class' => 'form-horizontal'],
                                'action' => ['reports/resolutions', 'company_id' => $model->company_id ?? null]
                            ]); ?>
                            
                            <?= Html::hiddenInput('company_id', $model->company_id ?? null) ?>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <?= $form->field($model, 'start_date')->textInput([
                                        'type' => 'date',
                                        'value' => $model->start_date
                                    ]) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'end_date')->textInput([
                                        'type' => 'date',
                                        'value' => $model->end_date
                                    ]) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'resolution_type')->dropDownList([
                                        'board' => 'Board Resolution',
                                        'shareholder' => 'Shareholder Resolution',
                                        'special' => 'Special Resolution',
                                        'ordinary' => 'Ordinary Resolution',
                                    ], ['prompt' => 'All Types']) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'status')->dropDownList([
                                        'draft' => 'Draft',
                                        'pending' => 'Pending',
                                        'approved' => 'Approved',
                                        'rejected' => 'Rejected',
                                        'withdrawn' => 'Withdrawn',
                                    ], ['prompt' => 'All Statuses']) ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <?= Html::submitButton('Generate Report', ['class' => 'btn btn-primary']) ?>
                                <?= Html::a('Reset', ['reports/resolutions', 'company_id' => $model->company_id ?? null], ['class' => 'btn btn-outline-secondary']) ?>
                            </div>
                            
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>

                    <!-- 🔹 Summary Statistics -->
                    <?php if (isset($summary)): ?>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Summary Statistics</h5>
                                    <div class="row text-center">
                                        <div class="col-md-2">
                                            <div class="border rounded p-2 bg-white">
                                                <h3 class="text-primary mb-0"><?= $summary['total_resolutions'] ?? 0 ?></h3>
                                                <small class="text-muted">Total Resolutions</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border rounded p-2 bg-white">
                                                <h3 class="text-success mb-0"><?= $summary['approved_resolutions'] ?? 0 ?></h3>
                                                <small class="text-muted">Approved</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border rounded p-2 bg-white">
                                                <h3 class="text-warning mb-0"><?= $summary['pending_resolutions'] ?? 0 ?></h3>
                                                <small class="text-muted">Pending</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border rounded p-2 bg-white">
                                                <h3 class="text-danger mb-0"><?= $summary['rejected_resolutions'] ?? 0 ?></h3>
                                                <small class="text-muted">Rejected</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="border rounded p-2 bg-white">
                                                <h3 class="text-info mb-0"><?= $summary['average_approval_time'] ?? 0 ?> days</h3>
                                                <small class="text-muted">Avg Approval Time</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 🔹 Report Results Table -->
                    <?php if ($dataProvider): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        'resolution_number',
                                        'title',
                                        [
                                            'attribute' => 'type',
                                            'value' => function($model) {
                                                return ucfirst($model['type']);
                                            }
                                        ],
                                        [
                                            'attribute' => 'status',
                                            'value' => function($model) {
                                                return ucfirst($model['status']);
                                            },
                                            'contentOptions' => function($model) {
                                                $status = $model['status'];
                                                return [
                                                    'class' => $status == 'approved' ? 'text-success font-weight-bold' : 
                                                              ($status == 'pending' ? 'text-warning' : 
                                                              ($status == 'rejected' ? 'text-danger' : 'text-muted'))
                                                ];
                                            }
                                        ],
                                        'created_date',
                                        'approved_date',
                                        'proposed_by',
                                        [
                                            'attribute' => 'days_to_approve',
                                            'label' => 'Days to Approve',
                                            'value' => function($model) {
                                                return $model['days_to_approve'] ? $model['days_to_approve'] . ' days' : 'N/A';
                                            }
                                        ],
                                    ],
                                    'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> resolutions',
                                    'tableOptions' => ['class' => 'table table-striped table-bordered'],
                                ]); ?>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info mt-4">
                        <h5>Welcome to Resolutions Reports</h5>
                        <p>Please select a date range and click "Generate Report" to view resolution data.</p>
                        <p><strong>Default Date Range:</strong> <?= date('M 01, Y', strtotime('-1 month')) ?> to <?= date('M t, Y') ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
