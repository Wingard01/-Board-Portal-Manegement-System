<?php


use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Executive Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="executive-management-index">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6">
                <h1><?= Html::encode($this->title) ?></h1>
                <p class="text-muted">Manage your organization's executive leadership</p>
            </div>
            <div class="col-md-6 text-right">
                <?= Html::a('<i class="fa fa-plus"></i> Appoint Executive', ['create'], ['class' => 'btn btn-success']) ?>
            </div>
        </div>
    </div>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?= Yii::$app->session->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?= Yii::$app->session->getFlash('error') ?>
        </div>
    <?php endif; ?>

    <!-- Organizational Chart -->
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <i class="fa fa-sitemap"></i> Organizational Chart
            </h3>
        </div>
        <div class="panel-body">
            <div id="orgChart" style="overflow-x: auto;"></div>
        </div>
    </div>

    <!-- Executive List -->
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <i class="fa fa-users"></i> Executive Team
            </h3>
        </div>
        <div class="panel-body">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-striped table-bordered'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'userName',
                        'label' => 'Executive',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $avatar = strtoupper(substr($model->user->name ?? 'U', 0, 1));
                            return '<div class="media">
                                <div class="media-left">
                                    <div class="avatar-circle">' . $avatar . '</div>
                                </div>
                                <div class="media-body">
                                    <h5 class="media-heading">' . Html::encode($model->user->name ?? 'Unknown') . '</h5>
                                    <small class="text-muted">' . Html::encode($model->user->email ?? '') . '</small>
                                </div>
                            </div>';
                        },
                    ],
                    [
                        'attribute' => 'position',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return '<span class="label label-primary">' . Html::encode($model->getPositionLabel()) . '</span>';
                        },
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'position',
                            array_merge(['' => 'All Positions'], \app\models\ExecutiveManagement::getPositions()),
                            ['class' => 'form-control']
                        ),
                    ],
                    [
                        'label' => 'Reports To',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if ($model->reportsToUser) {
                                $supervisor = \app\models\ExecutiveManagement::find()
                                    ->where(['user_id' => $model->reports_to_user_id, 'is_active' => true])
                                    ->one();
                                return Html::encode($model->reportsToUser->name) . '<br>' .
                                    '<small class="text-muted">' . Html::encode($supervisor ? $supervisor->position : '') . '</small>';
                            }
                            return '<span class="text-muted">Board of Directors</span>';
                        },
                    ],
                    [
                        'attribute' => 'departmentName',
                        'label' => 'Department',
                        'value' => function ($model) {
                            return $model->department ? $model->department->name : '—';
                        },
                    ],
                    [
                        'label' => 'Direct Reports',
                        'value' => function ($model) {
                            return $model->getDirectReportsCount();
                        },
                        'contentOptions' => ['class' => 'text-center'],
                        'headerOptions' => ['class' => 'text-center'],
                    ],
                    [
                        'attribute' => 'appointment_date',
                        'format' => 'date',
                        'filter' => Html::activeTextInput($searchModel, 'appointment_date', [
                            'class' => 'form-control',
                            'type' => 'date'
                        ]),
                    ],
                    [
                        'attribute' => 'is_active',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->is_active 
                                ? '<span class="label label-success">Active</span>' 
                                : '<span class="label label-danger">Inactive</span>';
                        },
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'is_active',
                            ['' => 'All', 1 => 'Active', 0 => 'Inactive'],
                            ['class' => 'form-control']
                        ),
                        'contentOptions' => ['class' => 'text-center'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fa fa-eye"></i>', $url, [
                                    'title' => 'View',
                                    'class' => 'btn btn-xs btn-info',
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fa fa-pencil"></i>', $url, [
                                    'title' => 'Update',
                                    'class' => 'btn btn-xs btn-warning',
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fa fa-trash"></i>', $url, [
                                    'title' => 'Delete',
                                    'class' => 'btn btn-xs btn-danger',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to remove this executive?',
                                        'method' => 'post',
                                    ],
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #3498db;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
}
.media-heading {
    margin-top: 5px;
    margin-bottom: 2px;
}
</style>

<?php
$this->registerJs("
function renderOrgChart(data) {
    var container = $('#orgChart');
    if (!data || !data.id) {
        container.html('<p class=\"text-muted\">No organizational structure available.</p>');
        return;
    }
    container.html(buildNodeHTML(data, 0));
}

function buildNodeHTML(node, level) {
    var indent = level * 40;
    var html = '<div style=\"margin-left: ' + indent + 'px; margin-bottom: 15px;\">';
    html += '<div class=\"org-node\">';
    html += '<div class=\"org-node-header\">' + node.name + '</div>';
    html += '<div class=\"org-node-position\">' + node.position_label + '</div>';
    if (node.department) {
        html += '<div class=\"org-node-dept\">' + node.department + '</div>';
    }
    html += '</div>';
    
    if (node.children && node.children.length > 0) {
        for (var i = 0; i < node.children.length; i++) {
            html += buildNodeHTML(node.children[i], level + 1);
        }
    }
    
    html += '</div>';
    return html;
}

var chartData = " . json_encode($orgChart) . ";
renderOrgChart(chartData);
");

$this->registerCss("
.org-node {
    display: inline-block;
    border: 2px solid #3498db;
    border-radius: 8px;
    padding: 15px;
    background-color: #ecf0f1;
    min-width: 220px;
    margin-bottom: 10px;
}
.org-node-header {
    font-weight: bold;
    color: #2c3e50;
    font-size: 14px;
}
.org-node-position {
    color: #3498db;
    font-size: 12px;
    margin-top: 3px;
}
.org-node-dept {
    color: #7f8c8d;
    font-size: 11px;
    margin-top: 2px;
}
");
?>


<?php
// ============================================
// views/executive-management/create.php
// ============================================

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Appoint Executive';
$this->params['breadcrumbs'][] = ['label' => 'Executive Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="executive-management-create">
    <div class="page-header">
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-muted">Add a new executive to the management team</p>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal']]); ?>

            <?= $form->field($model, 'user_id', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($users, 'id', function($user) {
                    return $user->name . ' (' . $user->email . ')';
                }), ['prompt' => '-- Select User --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'position', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(\app\models\ExecutiveManagement::getPositions(), ['prompt' => '-- Select Position --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'reports_to_user_id', ['template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($executives, 'user_id', function($exec) {
                    return $exec->user->name . ' (' . $exec->position . ')';
                }), ['prompt' => 'Board of Directors (CEO)', 'class' => 'form-control'])
                ->hint('Leave empty if reporting directly to the Board') ?>

            <?= $form->field($model, 'reports_to_board_id', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($boards, 'id', 'name'), ['prompt' => '-- Select Board --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'department_id', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->dropDownList(ArrayHelper::map($departments, 'id', 'name'), ['prompt' => '-- Select Department --', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'appointment_date', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->textInput(['type' => 'date', 'class' => 'form-control']) ?>

            <?= $form->field($model, 'term_end_date', ['template' => '{label}<div class="col-sm-9">{input}{hint}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->textInput(['type' => 'date', 'class' => 'form-control'])
                ->hint('Leave empty for indefinite term') ?>

            <?= $form->field($model, 'responsibilities', ['template' => '{label}<div class="col-sm-9">{input}{error}</div>', 'labelOptions' => ['class' => 'col-sm-3 control-label']])
                ->textarea(['rows' => 6, 'class' => 'form-control']) ?>

            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <?= Html::submitButton('<i class="fa fa-check"></i> Appoint Executive', ['class' => 'btn btn-success']) ?>
                    <?= Html::a('<i class="fa fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-default']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
