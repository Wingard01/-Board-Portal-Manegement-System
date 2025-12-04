<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\CompanyReport;

$this->title = 'Attendance Reports';
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $companyId]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="attendance-report">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title"><?= $this->title ?></h3>
                        <?= Html::a('<i class="fa fa-upload"></i> Submit Attendance Report', 
                            ['submit', 'company_id' => $companyId, 'report_type' => 'attendance'], 
                            ['class' => 'btn btn-success btn-sm']
                        ) ?>
                        <?= Html::a('<i class="fa fa-file-excel"></i> Export to Excel', 
                            ['export-attendance', 'company_id' => $companyId], 
                            ['class' => 'btn btn-primary btn-sm']
                        ) ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title">Filter Attendance Data</h5>
                        </div>
                        <div class="card-body">
                            <?php $form = ActiveForm::begin([
                                'method' => 'get',
                                'action' => ['attendance', 'company_id' => $companyId],
                            ]) ?>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <?= $form->field($model, 'start_date')->input('date') ?>
                                </div>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'end_date')->input('date') ?>
                                </div>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'employee_id')->dropDownList(
                                        ['' => 'All Employees'] + \yii\helpers\ArrayHelper::map(
                                            \app\models\User::find()->where(['company_id' => $companyId])->all(), 
                                            'id', 
                                            'username'
                                        )
                                    ) ?>
                                </div>
                            </div>
                            
                            <?php 
                            // Only show department filter if Department model exists
                            if (class_exists('app\models\Department')): ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <?= $form->field($model, 'department_id')->dropDownList(
                                        ['' => 'All Departments'] + \yii\helpers\ArrayHelper::map(
                                            \app\models\Department::find()->where(['company_id' => $companyId])->all(), 
                                            'id', 
                                            'name'
                                        )
                                    ) ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <?= Html::submitButton('<i class="fa fa-search"></i> Generate Report', 
                                    ['class' => 'btn btn-primary']
                                ) ?>
                                <?= Html::a('<i class="fa fa-refresh"></i> Reset', 
                                    ['attendance', 'company_id' => $companyId], 
                                    ['class' => 'btn btn-default']
                                ) ?>
                            </div>
                            
                            <?php ActiveForm::end() ?>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <?php if ($dataProvider && $dataProvider->getTotalCount() > 0): ?>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info">
                                        <i class="fa fa-users"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Employees</span>
                                        <span class="info-box-number"><?= $dataProvider->getTotalCount() ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-success">
                                        <i class="fa fa-calendar-check"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Average Attendance</span>
                                        <span class="info-box-number">
                                            <?php
                                            $totalRate = 0;
                                            $count = 0;
                                            foreach ($dataProvider->getModels() as $record) {
                                                if (isset($record['attendance_rate'])) {
                                                    $totalRate += $record['attendance_rate'];
                                                    $count++;
                                                }
                                            }
                                            echo $count > 0 ? round($totalRate / $count, 1) . '%' : '0%';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning">
                                        <i class="fa fa-user-times"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Absences</span>
                                        <span class="info-box-number">
                                            <?php
                                            $totalAbsences = 0;
                                            foreach ($dataProvider->getModels() as $record) {
                                                $totalAbsences += $record['absent_days'] ?? 0;
                                            }
                                            echo $totalAbsences;
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-danger">
                                        <i class="fa fa-clock"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Late Arrivals</span>
                                        <span class="info-box-number">
                                            <?php
                                            $totalLate = 0;
                                            foreach ($dataProvider->getModels() as $record) {
                                                $totalLate += $record['late_count'] ?? 0;
                                            }
                                            echo $totalLate;
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Report Table -->
                    <?php if ($dataProvider): ?>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Attendance Report Results</h5>
                            </div>
                            <div class="card-body">
                                <?php Pjax::begin(['id' => 'attendance-report-pjax']) ?>
                                
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'tableOptions' => ['class' => 'table table-bordered table-hover'],
                                    'layout' => "{summary}\n{items}\n{pager}",
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        
                                        [
                                            'attribute' => 'employee_name',
                                            'header' => 'Employee',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                return Html::encode($data['employee_name'] ?? 'Unknown');
                                            }
                                        ],
                                        
                                        [
                                            'attribute' => 'employee_id',
                                            'header' => 'Employee ID',
                                            'visible' => false,
                                        ],
                                        
                                        [
                                            'attribute' => 'department',
                                            'header' => 'Department',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                return Html::encode($data['department'] ?? 'N/A');
                                            },
                                            'visible' => class_exists('app\models\Department'),
                                        ],
                                        
                                        [
                                            'attribute' => 'total_days',
                                            'header' => 'Working Days',
                                            'contentOptions' => ['style' => 'text-align: center;']
                                        ],
                                        
                                        [
                                            'attribute' => 'present_days',
                                            'header' => 'Days Present',
                                            'contentOptions' => ['style' => 'text-align: center;']
                                        ],
                                        
                                        [
                                            'attribute' => 'absent_days',
                                            'header' => 'Days Absent',
                                            'contentOptions' => ['style' => 'text-align: center;']
                                        ],
                                        
                                        [
                                            'attribute' => 'late_count',
                                            'header' => 'Late Arrivals',
                                            'contentOptions' => ['style' => 'text-align: center;']
                                        ],
                                        
                                        [
                                            'attribute' => 'attendance_rate',
                                            'header' => 'Attendance Rate',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $rate = $data['attendance_rate'] ?? 0;
                                                $color = $rate >= 90 ? 'success' : ($rate >= 75 ? 'warning' : 'danger');
                                                return '<span class="badge badge-' . $color . '">' . $rate . '%</span>';
                                            },
                                            'contentOptions' => ['style' => 'text-align: center;']
                                        ],
                                        
                                        [
                                            'attribute' => 'remarks',
                                            'header' => 'Remarks',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $rate = $data['attendance_rate'] ?? 0;
                                                if ($rate >= 90) {
                                                    return '<span class="text-success">Excellent</span>';
                                                } elseif ($rate >= 75) {
                                                    return '<span class="text-warning">Satisfactory</span>';
                                                } else {
                                                    return '<span class="text-danger">Needs Improvement</span>';
                                                }
                                            }
                                        ],
                                        
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'template' => '{view}',
                                            'buttons' => [
                                                'view' => function($url, $data) use ($companyId) {
                                                    if (isset($data['employee_id'])) {
                                                        return Html::a('<i class="fa fa-eye"></i> Details', 
                                                            ['attendance-details', 'company_id' => $companyId, 'employee_id' => $data['employee_id']], 
                                                            ['class' => 'btn btn-xs btn-info']
                                                        );
                                                    }
                                                    return '';
                                                }
                                            ],
                                            'contentOptions' => ['style' => 'text-align: center; width: 100px;']
                                        ],
                                    ],
                                ]) ?>
                                
                                <?php Pjax::end() ?>
                                
                                <!-- Export Options -->
                                <div class="mt-4">
                                    <div class="btn-group">
                                        <?= Html::a('<i class="fa fa-file-pdf"></i> Export as PDF', 
                                            ['export-attendance', 'company_id' => $companyId, 'format' => 'pdf'], 
                                            ['class' => 'btn btn-danger', 'target' => '_blank']
                                        ) ?>
                                        <?= Html::a('<i class="fa fa-file-excel"></i> Export as Excel', 
                                            ['export-attendance', 'company_id' => $companyId, 'format' => 'excel'], 
                                            ['class' => 'btn btn-success']
                                        ) ?>
                                        <?= Html::a('<i class="fa fa-print"></i> Print Report', 
                                            'javascript:window.print()', 
                                            ['class' => 'btn btn-info']
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            Please select date range and filters to generate the attendance report.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Initialize date pickers
    $('#attendancereport-start_date, #attendancereport-end_date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true
    });
JS);
?>