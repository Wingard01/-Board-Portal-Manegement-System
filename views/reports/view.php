<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;

$this->title = 'Attendance Report';
$this->params['breadcrumbs'][] = $this->title;

// Get employees and departments list
$employeesList = \app\models\AttendanceReport::getEmployeesList($model->company_id ?? null);
$departmentsList = \app\models\AttendanceReport::getDepartmentsList();
?>

<div class="report-attendance">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><?= Html::encode($this->title) ?></h4>
                    <?php if (!empty($model->company_id)): ?>
                        <span class="badge badge-info">Company ID: <?= Html::encode($model->company_id) ?></span>
                    <?php endif; ?>
                </div>

                <div class="card-body">

                    <!-- Filters -->
                    <?php $form = ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['reports/attendance']
                    ]); ?>

                    <?= Html::hiddenInput('company_id', $model->company_id ?? null) ?>

                    <div class="row">
                        <div class="col-md-3">
                            <?= $form->field($model, 'start_date')->input('date', ['value' => $model->start_date]) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $form->field($model, 'end_date')->input('date', ['value' => $model->end_date]) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $form->field($model, 'department_id')->dropDownList(
                                $departmentsList,
                                ['prompt' => 'All Departments', 'value' => $model->department_id]
                            ) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $form->field($model, 'employee_id')->dropDownList(
                                $employeesList,
                                ['prompt' => 'All Employees', 'value' => $model->employee_id]
                            ) ?>
                        </div>
                    </div>

                    <div class="form-group mt-2">
                        <?= Html::submitButton('Generate Report', ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Reset', ['reports/attendance', 'company_id' => $model->company_id ?? null], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <!-- Report Table -->
                    <?php if ($dataProvider && $dataProvider->getTotalCount() > 0): ?>
                        <div class="table-responsive mt-4">
                            <?= GridView::widget([
                                'dataProvider' => $dataProvider,
                                'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> employees',
                                'tableOptions' => ['class' => 'table table-striped table-bordered'],
                                'columns' => [
                                    ['class' => 'yii\grid\SerialColumn'],
                                    'employee_name',
                                    'department',

                                    // Attendance by Days
                                    ['attribute' => 'total_days', 'label' => 'Working Days'],
                                    ['attribute' => 'present_days', 'label' => 'Present Days'],
                                    ['attribute' => 'absent_days', 'label' => 'Absent Days'],
                                    ['attribute' => 'late_days', 'label' => 'Late Days'],

                                    // Attendance by Meetings (optional)
                                    ['attribute' => 'total_meetings', 'label' => 'Total Meetings'],
                                    ['attribute' => 'attended_meetings', 'label' => 'Attended Meetings'],
                                    ['attribute' => 'missed_meetings', 'label' => 'Missed Meetings'],

                                    // Attendance Rate %
                                    [
                                        'attribute' => 'attendance_rate',
                                        'label' => 'Attendance Rate %',
                                        'value' => fn($model) => $model['attendance_rate'] . '%',
                                        'contentOptions' => fn($model) => [
                                            'class' => ((float)$model['attendance_rate'] >= 90 ? 'text-success font-weight-bold' :
                                                        ((float)$model['attendance_rate'] >= 80 ? 'text-warning' : 'text-danger'))
                                        ]
                                    ],
                                ],
                            ]); ?>
                        </div>
                    <?php elseif ($dataProvider && $dataProvider->getTotalCount() === 0): ?>
                        <div class="alert alert-warning mt-4">
                            <h5>No Results Found</h5>
                            <p>No attendance records found for the selected criteria. Please try different filters.</p>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info mt-4">
                            <h5>Welcome to Attendance Reports</h5>
                            <p>Please select a date range and click <strong>"Generate Report"</strong> to view attendance data.</p>
                            <p><strong>Default Date Range:</strong> <?= date('M 01, Y') ?> to <?= date('M t, Y') ?></p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>
