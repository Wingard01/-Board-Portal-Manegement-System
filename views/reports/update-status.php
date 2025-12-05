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

<style>
    .card-modern {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .page-header {
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0a0c0e;
        margin-bottom: 0;
    }
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin-top: 6px;
        position: relative;
    }
    .double-line::after {
        content: "";
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }
    .btn-modern {
        border-radius: 6px;
        padding: 6px 12px;
    }
</style>

<div class="card-modern">
    <h4 class="page-header">
        <span class="icon-circle"><i class="fa fa-edit"></i></span>
        Update Report Status
    </h4>
    <hr class="double-line">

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
                ['prompt' => 'Select Status', 'class' => 'form-control']
            )->label('New Status') ?>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'review_notes')->textarea([
                'rows' => 6,
                'placeholder' => 'Enter review comments, feedback, or reason for status change...',
                'class' => 'form-control'
            ])->label('Review Notes') ?>
        </div>
    </div>
    
    <div class="form-group mt-3">
        <?= Html::submitButton('<i class="fa fa-check"></i> Update Status', 
            ['class' => 'btn btn-primary btn-modern']
        ) ?>
        <?= Html::a('<i class="fa fa-times"></i> Cancel', 
            ['view', 'id' => $model->id], 
            ['class' => 'btn btn-secondary btn-modern']
        ) ?>
    </div>
    
    <?php ActiveForm::end() ?>

    <!-- Status Guide -->
    <div class="card-modern mt-4">
        <h5 class="mb-3">Status Guide</h5>
        <div class="row">
            <?php 
            $descriptions = [
                'pending' => 'Report has been submitted and is awaiting review.',
                'reviewed' => 'Report has been reviewed but not yet approved.',
                'approved' => 'Report has been approved and is considered final.',
                'rejected' => 'Report has been rejected and requires resubmission.',
                'archived' => 'Report has been archived for historical reference.',
            ];
            ?>
            <?php foreach (CompanyReport::getStatusOptions() as $status => $label): ?>
                <div class="col-md-12 mb-2">
                    <strong><?= $label ?></strong>
                    <p class="text-muted small mb-0"><?= $descriptions[$status] ?? '' ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
