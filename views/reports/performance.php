<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\CompanyReport;

$this->title = 'Performance Reports';
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $companyId]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="performance-report">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title"><?= $this->title ?></h3>
                        <?= Html::a('<i class="fa fa-upload"></i> Submit Performance Report', 
                            ['submit', 'company_id' => $companyId, 'report_type' => 'performance'], 
                            ['class' => 'btn btn-success btn-sm']
                        ) ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title">Filter Performance Data</h5>
                        </div>
                        <div class="card-body">
                            <?php $form = ActiveForm::begin([
                                'method' => 'get',
                                'action' => ['performance', 'company_id' => $companyId],
                            ]) ?>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <?= $form->field($model, 'year')->dropDownList(
                                        array_combine(
                                            range(date('Y') - 5, date('Y')),
                                            range(date('Y') - 5, date('Y'))
                                        ),
                                        ['prompt' => 'Select Year']
                                    ) ?>
                                </div>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'quarter')->dropDownList([
                                        '' => 'All Quarters',
                                        '1' => 'Q1 (Jan-Mar)',
                                        '2' => 'Q2 (Apr-Jun)',
                                        '3' => 'Q3 (Jul-Sep)',
                                        '4' => 'Q4 (Oct-Dec)'
                                    ]) ?>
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
                            
                            <?php if (class_exists('app\models\Department')): ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'department_id')->dropDownList(
                                        ['' => 'All Departments'] + \yii\helpers\ArrayHelper::map(
                                            \app\models\Department::find()->where(['company_id' => $companyId])->all(), 
                                            'id', 
                                            'name'
                                        )
                                    ) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'kpi_category')->dropDownList([
                                        '' => 'All Categories',
                                        'productivity' => 'Productivity',
                                        'quality' => 'Quality',
                                        'efficiency' => 'Efficiency',
                                        'customer_service' => 'Customer Service',
                                        'teamwork' => 'Teamwork',
                                        'innovation' => 'Innovation'
                                    ]) ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'rating_min')->dropDownList([
                                        '' => 'Any Rating',
                                        '1' => '1 Star & Above',
                                        '2' => '2 Stars & Above',
                                        '3' => '3 Stars & Above',
                                        '4' => '4 Stars & Above',
                                        '5' => '5 Stars Only'
                                    ])->label('Minimum Rating') ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <?= Html::submitButton('<i class="fa fa-search"></i> Generate Report', 
                                    ['class' => 'btn btn-primary']
                                ) ?>
                                <?= Html::a('<i class="fa fa-refresh"></i> Reset', 
                                    ['performance', 'company_id' => $companyId], 
                                    ['class' => 'btn btn-default']
                                ) ?>
                            </div>
                            
                            <?php ActiveForm::end() ?>
                        </div>
                    </div>

                    <!-- Performance Summary -->
                    <?php if ($dataProvider && $dataProvider->getTotalCount() > 0): ?>
                        <?php
                        // Calculate summary statistics
                        $models = $dataProvider->getModels();
                        $totalScore = 0;
                        $totalEmployees = count($models);
                        $ratingDistribution = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                        
                        foreach ($models as $record) {
                            $score = $record['score'] ?? 0;
                            $totalScore += $score;
                            
                            // Categorize by rating
                            $rating = round($score / 20); // Assuming score out of 100
                            if ($rating >= 1 && $rating <= 5) {
                                $ratingDistribution[$rating]++;
                            }
                        }
                        
                        $averageScore = $totalEmployees > 0 ? round($totalScore / $totalEmployees, 1) : 0;
                        ?>
                        
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-primary">
                                        <i class="fa fa-users"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Employees Rated</span>
                                        <span class="info-box-number"><?= $totalEmployees ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-success">
                                        <i class="fa fa-chart-line"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Average Score</span>
                                        <span class="info-box-number"><?= $averageScore ?>/100</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info">
                                        <i class="fa fa-star"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Top Performers</span>
                                        <span class="info-box-number">
                                            <?= count(array_filter($models, fn($m) => ($m['score'] ?? 0) >= 90)) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning">
                                        <i class="fa fa-exclamation-triangle"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Needs Improvement</span>
                                        <span class="info-box-number">
                                            <?= count(array_filter($models, fn($m) => ($m['score'] ?? 0) < 70)) ?>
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
                                <h5 class="card-title">Performance Report Results</h5>
                            </div>
                            <div class="card-body">
                                <?php Pjax::begin(['id' => 'performance-report-pjax']) ?>
                                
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
                                                $name = Html::encode($data['employee_name'] ?? 'Unknown');
                                                $id = isset($data['employee_id']) ? 
                                                    '<br><small class="text-muted">ID: ' . $data['employee_id'] . '</small>' : '';
                                                return $name . $id;
                                            }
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
                                            'attribute' => 'position',
                                            'header' => 'Position',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                return Html::encode($data['position'] ?? 'N/A');
                                            }
                                        ],
                                        
                                        [
                                            'attribute' => 'score',
                                            'header' => 'Score',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $score = $data['score'] ?? 0;
                                                $rating = round($score / 20); // Convert to 1-5 stars
                                                $stars = '';
                                                for ($i = 1; $i <= 5; $i++) {
                                                    $stars .= $i <= $rating ? 
                                                        '<i class="fa fa-star text-warning"></i>' : 
                                                        '<i class="fa fa-star text-muted"></i>';
                                                }
                                                
                                                $color = match(true) {
                                                    $score >= 90 => 'success',
                                                    $score >= 80 => 'info',
                                                    $score >= 70 => 'primary',
                                                    $score >= 60 => 'warning',
                                                    default => 'danger'
                                                };
                                                
                                                return '<div class="d-flex align-items-center">
                                                    <div class="mr-2">' . $stars . '</div>
                                                    <div>
                                                        <span class="badge badge-' . $color . '">' . $score . '/100</span>
                                                    </div>
                                                </div>';
                                            },
                                            'contentOptions' => ['style' => 'width: 150px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'rating',
                                            'header' => 'Rating',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $score = $data['score'] ?? 0;
                                                $rating = round($score / 20);
                                                
                                                $ratings = [
                                                    5 => ['label' => 'Excellent', 'color' => 'success'],
                                                    4 => ['label' => 'Good', 'color' => 'info'],
                                                    3 => ['label' => 'Average', 'color' => 'primary'],
                                                    2 => ['label' => 'Fair', 'color' => 'warning'],
                                                    1 => ['label' => 'Poor', 'color' => 'danger']
                                                ];
                                                
                                                $ratingInfo = $ratings[$rating] ?? $ratings[3];
                                                return '<span class="badge badge-' . $ratingInfo['color'] . '">' . 
                                                       $ratingInfo['label'] . '</span>';
                                            },
                                            'contentOptions' => ['style' => 'width: 100px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'kpi_achievement',
                                            'header' => 'KPI Achievement',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                $achievement = $data['kpi_achievement'] ?? 0;
                                                $color = $achievement >= 100 ? 'success' : 
                                                        ($achievement >= 90 ? 'info' : 
                                                        ($achievement >= 80 ? 'primary' : 
                                                        ($achievement >= 70 ? 'warning' : 'danger')));
                                                return '<div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-' . $color . '" 
                                                         role="progressbar" 
                                                         style="width: ' . min($achievement, 100) . '%;"
                                                         aria-valuenow="' . $achievement . '" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        ' . $achievement . '%
                                                    </div>
                                                </div>';
                                            },
                                            'contentOptions' => ['style' => 'width: 150px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'review_period',
                                            'header' => 'Review Period',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                return Html::encode($data['review_period'] ?? 'N/A');
                                            },
                                            'contentOptions' => ['style' => 'width: 120px;']
                                        ],
                                        
                                        [
                                            'attribute' => 'reviewer',
                                            'header' => 'Reviewed By',
                                            'format' => 'raw',
                                            'value' => function($data) {
                                                return Html::encode($data['reviewer'] ?? 'N/A');
                                            }
                                        ],
                                        
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'template' => '{view}',
                                            'buttons' => [
                                                'view' => function($url, $data) use ($companyId) {
                                                    if (isset($data['employee_id'])) {
                                                        return Html::a('<i class="fa fa-eye"></i> Details', 
                                                            ['performance-details', 
                                                             'company_id' => $companyId, 
                                                             'employee_id' => $data['employee_id'] ?? 0,
                                                             'year' => $data['year'] ?? date('Y')
                                                            ], 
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
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            Please select year and filters to generate the performance report.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Initialize tooltips
    $('[title]').tooltip();
JS);
?>