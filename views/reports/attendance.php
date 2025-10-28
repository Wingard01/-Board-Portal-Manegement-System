<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use app\models\MeetingAttendance;
use app\models\Company;

$this->title = 'Attendance Report';
$this->params['breadcrumbs'][] = $this->title;

// Get employees and departments list for filters (for report mode)
$employeesList = \app\models\AttendanceReport::getEmployeesList($model->name ?? null);
$departmentsList = \app\models\AttendanceReport::getDepartmentsList();
?>

<div class="report-attendance">
    <div class="row">
        <div class="col-12">
            <div class="card">

                <?php
 // or Company depending on your model name
$companyName = null;

if (!empty($model->company_id)) {
    $company = Company::findOne($model->company_id);
    $companyName = $company ? $company->name : null;
}
?>

<div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title"><?= Html::encode($this->title) ?></h4>
    <?php if ($companyName): ?>
        <span class="badge badge-info">Company: <?= Html::encode($companyName) ?></span>
    <?php endif; ?>
</div>


                <!-- Card Body -->
                <div class="card-body">

                    <!-- Report Filters -->
                    <?php if (isset($model)): ?>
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

                        <div class="form-group mt-3">
                            <?= Html::submitButton('Generate Report', ['class' => 'btn btn-primary']) ?>
                            <?= Html::a('Reset', ['reports/attendance', 'company_id' => $model->company_id ?? null], ['class' => 'btn btn-outline-secondary']) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    <?php endif; ?>

                    <!-- Attendance Report GridView -->
                    <?php if (isset($dataProvider)): ?>
                        <?php if ($dataProvider->getTotalCount() > 0): ?>
                            <div class="table-responsive mt-4">
                                <?= GridView::widget([
                                    'dataProvider' => $dataProvider,
                                    'summary' => 'Showing <b>{begin}-{end}</b> of <b>{totalCount}</b> employees',
                                    'tableOptions' => ['class' => 'table table-striped table-bordered'],
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        'employee_name',
                                        'department',
                                        ['attribute' => 'total_days', 'label' => 'Working Days'],
                                        ['attribute' => 'present_days', 'label' => 'Present Days'],
                                        ['attribute' => 'absent_days', 'label' => 'Absent Days'],
                                        ['attribute' => 'late_days', 'label' => 'Late Days'],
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
                        <?php else: ?>
                            <div class="alert alert-warning mt-4">
                                <h5>No Results Found</h5>
                                <p>No attendance records found for the selected criteria. Please try different filters.</p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info mt-4">
                            <h5>Welcome to Attendance Reports</h5>
                            <p>Please select a date range and click <strong>"Generate Report"</strong> to view attendance data.</p>
                            <p><strong>Default Date Range:</strong> <?= date('M 01, Y') ?> to <?= date('M t, Y') ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Meeting Attendance Form -->
                    <?php if (isset($meeting) && isset($departments) && count($departments) > 0): ?>
                        <div class="mt-5 border-top pt-4">
                            <h2>Meeting Attendance: <?= Html::encode($meeting->title) ?></h2>
                            <p class="text-muted">Meeting Date: <?= Yii::$app->formatter->asDate($meeting->meeting_date) ?></p>

                            <?php $form = ActiveForm::begin([
                                'action' => ['meeting/save-attendance', 'id' => $meeting->id],
                                'options' => ['class' => 'meeting-attendance-form']
                            ]); ?>

                            <?= Html::hiddenInput('meeting_id', $meeting->id) ?>

                            <div class="row">
                                <?php foreach ($departments as $department): ?>
                                    <div class="col-md-4 mb-4">
                                        <div class="card department-card">
                                            <div class="card-header bg-light">
                                                <h5 class="card-title mb-0">
                                                    <?= Html::encode($department->name) ?>
                                                    <small class="text-muted">(<?= count($department->members) ?> members)</small>
                                                </h5>
                                            </div>
                                            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                                <?php if (count($department->members) > 0): ?>
                                                    <?php foreach ($department->members as $index => $member): ?>
                                                        <div class="form-check mb-2">
                                                            <?= Html::checkbox(
                                                                "attendance[$member->user_id]",
                                                                MeetingAttendance::find()
                                                                    ->where([
                                                                        'meeting_id' => $meeting->id, 
                                                                        'user_id' => $member->user_id
                                                                    ])->exists(),
                                                                [
                                                                    'id' => "attendance_$member->user_id",
                                                                    'class' => 'form-check-input attendance-checkbox',
                                                                    'value' => $member->user_id
                                                                ]
                                                            ) ?>
                                                            <label class="form-check-label" for="attendance_<?= $member->user_id ?>">
                                                                <?= Html::encode($member->user->full_name ?? $member->user->username) ?>
                                                                <?php if (!empty($member->user->position)): ?>
                                                                    <br><small class="text-muted"><?= Html::encode($member->user->position) ?></small>
                                                                <?php endif; ?>
                                                            </label>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <p class="text-muted">No members in this department</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-4">
                                <div class="form-group">
                                    <?= Html::submitButton('Save Attendance', [
                                        'class' => 'btn btn-success btn-lg',
                                        'name' => 'save-attendance'
                                    ]) ?>
                                    
                                    <?= Html::a('Select All', '#', [
                                        'class' => 'btn btn-outline-primary',
                                        'id' => 'select-all-btn'
                                    ]) ?>
                                    
                                    <?= Html::a('Deselect All', '#', [
                                        'class' => 'btn btn-outline-secondary',
                                        'id' => 'deselect-all-btn'
                                    ]) ?>
                                </div>
                            </div>

                            <?php ActiveForm::end(); ?>
                        </div>

                        <?php
                        // JavaScript for select all/deselect all functionality
                        $this->registerJs(<<<JS
                            // Select all functionality
                            $('#select-all-btn').on('click', function(e) {
                                e.preventDefault();
                                $('.attendance-checkbox').prop('checked', true);
                            });
                            
                            // Deselect all functionality
                            $('#deselect-all-btn').on('click', function(e) {
                                e.preventDefault();
                                $('.attendance-checkbox').prop('checked', false);
                            });
                            
                            // Department card select all (double click on department header)
                            $('.department-card .card-header').on('dblclick', function() {
                                var departmentCard = $(this).closest('.department-card');
                                var checkboxes = departmentCard.find('.attendance-checkbox');
                                var allChecked = checkboxes.length === checkboxes.filter(':checked').length;
                                
                                checkboxes.prop('checked', !allChecked);
                            });
                        JS);
                        ?>
                    <?php elseif (isset($meeting)): ?>
                        <div class="alert alert-warning mt-4">
                            <h5>No Departments Found</h5>
                            <p>No departments are available for this meeting. Please ensure departments and members are properly set up.</p>
                        </div>
                    <?php endif; ?>

                </div> <!-- /.card-body -->
            </div> <!-- /.card -->
        </div>
    </div>
</div>