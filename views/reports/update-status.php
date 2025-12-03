<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\CompanyReport;

$this->title = 'Update Report Status: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $model->company_id]];
$this->params['breadcrumbs'][] = ['label' => 'Submissions', 'url' => ['submissions', 'company_id' => $model->company_id]];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update Status';
?>

<div class="company-report-update-status">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= $this->title ?></h3>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> Updating the status of report: 
                <strong><?= Html::encode($model->title) ?></strong>
                <br>
                Submitted by: <?= $model->uploader ? $model->uploader->username : 'Unknown' ?> 
                on <?= Yii::$app->formatter->asDatetime($model->upload_date, 'php:d M Y H:i') ?>
            </div>
            
            <?php $form = ActiveForm::begin() ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(
                        CompanyReport::getStatusOptions(), 
                        ['prompt' => 'Select Status']
                    )->label('New Status') ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'review_notes')->textarea([
                        'rows' => 6,
                        'placeholder' => 'Enter review comments, feedback, or reason for status change...'
                    ])->label('Review Notes') ?>
                </div>
            </div>
            
            <div class="form-group">
                <?= Html::submitButton('<i class="fa fa-check"></i> Update Status', 
                    ['class' => 'btn btn-primary']
                ) ?>
                
                <?= Html::a('<i class="fa fa-times"></i> Cancel', 
                    ['view', 'id' => $model->id], 
                    ['class' => 'btn btn-default']
                ) ?>
            </div>
            
            <?php ActiveForm::end() ?>
            
            <!-- Status Guide -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title">Status Guide</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach (CompanyReport::getStatusOptions() as $status => $label): ?>
                            <?php
                            $descriptions = [
                                'pending' => 'Report has been submitted and is awaiting review.',
                                'reviewed' => 'Report has been reviewed but not yet approved.',
                                'approved' => 'Report has been approved and is considered final.',
                                'rejected' => 'Report has been rejected and requires resubmission.',
                                'archived' => 'Report has been archived for historical reference.',
                            ];
                            ?>
                            <div class="col-md-12 mb-2">
                                <strong><?= $label ?></strong>
                                <p class="text-muted small mb-0"><?= $descriptions[$status] ?? '' ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>