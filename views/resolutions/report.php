<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\ResolutionsReport $model */
/** @var array $reportData */

$this->title = 'Resolutions Report';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="resolutions-report">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="report-form">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'start_date')->textInput(['type' => 'date']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'end_date')->textInput(['type' => 'date']) ?>
            </div>
            <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
            <div class="col-md-3">
                <?= $form->field($model, 'company_id')->dropDownList(
                    $model->getCompaniesList(),
                    ['prompt' => 'All Companies']
                ) ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'resolution_type')->dropDownList(
                    $model->getResolutionTypes(),
                    ['prompt' => 'All Types']
                ) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'status')->dropDownList(
                    $model->getStatusOptions(),
                    ['prompt' => 'All Statuses']
                ) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('Generate Report', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Reset', ['report'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php if ($reportData): ?>
        <div class="report-results mt-4">
            <h3>Report Summary</h3>
            
            <!-- Summary Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Resolutions</h5>
                            <h2 class="card-text"><?= $reportData['summary']['total_resolutions'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Approved</h5>
                            <h2 class="card-text"><?= $reportData['summary']['approved_resolutions'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Pending</h5>
                            <h2 class="card-text"><?= $reportData['summary']['pending_resolutions'] ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-danger mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Rejected</h5>
                            <h2 class="card-text"><?= $reportData['summary']['rejected_resolutions'] ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($reportData['summary']['average_approval_time']): ?>
                <div class="alert alert-info">
                    <strong>Average Approval Time:</strong> 
                    <?= $reportData['summary']['average_approval_time'] ?> days
                </div>
            <?php endif; ?>

            <h3>Resolutions Details</h3>
            <?= GridView::widget([
                'dataProvider' => $reportData['dataProvider'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'title',
                    'type',
                    'status',
                    [
                        'attribute' => 'meeting.title',
                        'label' => 'Meeting',
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => ['datetime', 'php:Y-m-d H:i'],
                    ],
                    [
                        'attribute' => 'approved_at',
                        'format' => ['datetime', 'php:Y-m-d H:i'],
                    ],
                ],
            ]); ?>
        </div>
    <?php endif; ?>
</div>