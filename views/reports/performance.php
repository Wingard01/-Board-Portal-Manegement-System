<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use app\models\Company;

$this->title = 'Performance Report';
$this->params['breadcrumbs'][] = $this->title;

// ✅ Fetch company name if company_id is provided
$companyName = null;
if (!empty($model->company_id)) {
    $company = Company::findOne($model->company_id);
    $companyName = $company ? $company->name : null;
}
?>

<div class="report-performance">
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
                                'action' => ['reports/performance', 'company_id' => $model->company_id ?? null]
                            ]); ?>
                            
                            <?= Html::hiddenInput('company_id', $model->company_id ?? null) ?>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <?= $form->field($model, 'year')->textInput([
                                        'type' => 'number',
                                        'min' => 2020,
                                        'max' => 2030,
                                        'value' => $model->year
                                    ]) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'quarter')->dropDownList([
                                        1 => 'Q1 (Jan-Mar)',
                                        2 => 'Q2 (Apr-Jun)', 
                                        3 => 'Q3 (Jul-Sep)',
                                        4 => 'Q4 (Oct-Dec)',
                                    ], ['prompt' => 'All Quarters']) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'department_id')->dropDownList([
                                        1 => 'IT',
                                        2 => 'HR',
                                        3 => 'Finance',
                                        4 => 'Operations'
                                    ], ['prompt' => 'All Departments']) ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <?= Html::submitButton('Generate Report', ['class' => 'btn btn-primary']) ?>
                                <?= Html::a('Reset', ['reports/performance', 'company_id' => $model->company_id ?? null], ['class' => 'btn btn-outline-secondary']) ?>
                            </div>
                            
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>

                    <!-- 🔹 Report Results -->
                    <?php if ($dataProvider): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        'employee_name',
                                        'department',
                                        'total_tasks',
                                        'completed_tasks',
                                        [
                                            'attribute' => 'completion_rate',
                                            'label' => 'Completion Rate %',
                                            'value' => function($model) {
                                                return $model['completion_rate'] . '%';
                                            },
                                            'contentOptions' => function($model) {
                                                $rate = $model['completion_rate'];
                                                return [
                                                    'class' => $rate >= 90 ? 'text-success font-weight-bold' : 
                                                              ($rate >= 70 ? 'text-warning' : 'text-danger')
                                                ];
                                            }
                                        ],
                                        [
                                            'attribute' => 'avg_rating',
                                            'label' => 'Avg Rating',
                                            'value' => function($model) {
                                                return isset($model['avg_rating']) && $model['avg_rating'] ? 
                                                    number_format($model['avg_rating'], 1) . '/5' : 'N/A';
                                            },
                                            'contentOptions' => function($model) {
                                                if (!isset($model['avg_rating']) || !$model['avg_rating']) return [];
                                                $rating = $model['avg_rating'];
                                                return [
                                                    'class' => $rating >= 4 ? 'text-success font-weight-bold' : 
                                                              ($rating >= 3 ? 'text-warning' : 'text-danger')
                                                ];
                                            }
                                        ],
                                    ],
                                    'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> employees',
                                    'tableOptions' => ['class' => 'table table-striped table-bordered'],
                                ]); ?>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info mt-4">
                        <h5>Welcome to Performance Reports</h5>
                        <p>Please select a year and click "Generate Report" to view performance data.</p>
                        <p><strong>Default Year:</strong> <?= date('Y') ?> (Current Year)</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
