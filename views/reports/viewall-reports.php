<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\CompanyReport;

/* @var $this yii\web\View */
/* @var $model app\models\CompanyReport */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'All Reports', 'url' => ['/reports/all']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }
    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }
    .form-header {
        font-size: 0.95rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
    }
    .icon-circle i {
        color: #000;
        font-size: 12px;
    }
    .card-modern {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .btn-modern {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 0.85rem;
    }
</style>

<div class="card-modern">

    <!-- Header -->
    <h4 class="form-header">
        <span class="icon-circle"><i class="fa fa-file-alt"></i></span>
        <?= Html::encode($this->title) ?>
    </h4>
    <hr class="double-line">

    <!-- Actions -->
    <div class="mb-3 d-flex gap-2 flex-wrap">
        <?= Html::a('<i class="fa fa-arrow-left"></i> Back', ['/reports/all'], ['class' => 'btn btn-primary btn-modern']) ?>

        <?php if ($model->file_path): ?>
            <?= Html::a('<i class="fa fa-download"></i> Download File', ['download', 'id' => $model->id], ['class' => 'btn btn-primary btn-modern']) ?>
            <?= Html::a('<i class="fa fa-eye"></i> Preview', Yii::getAlias('@web') . $model->file_path, ['class' => 'btn btn-primary btn-modern', 'target' => '_blank']) ?>
        <?php endif; ?>
    </div>

    <!-- Report Details -->
    <div class="card-modern">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                [
                    'label' => 'Company',
                    'value' => $model->company ? $model->company->name : 'N/A',
                ],
                'title',
                [
                    'label' => 'Report Type',
                    'value' => CompanyReport::getReportTypeOptions()[$model->report_type] ?? $model->report_type,
                ],
                'description:html',
                [
                    'label' => 'Submitted By',
                    'value' => $model->uploader
                        ? $model->uploader->username . ' on ' .
                          Yii::$app->formatter->asDatetime($model->upload_date, 'php:d M Y H:i')
                        : Yii::$app->formatter->asDatetime($model->upload_date, 'php:d M Y H:i'),
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function($model){
                        $colors = [
                            'pending' => 'warning',
                            'reviewed' => 'info',
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        $color = $colors[$model->status] ?? 'secondary';
                        return '<span class="badge badge-' . $color . '">' .
                               (CompanyReport::getStatusOptions()[$model->status] ?? $model->status) .
                               '</span>';
                    }
                ],
                [
                    'label' => 'Review Information',
                    'format' => 'raw',
                    'value' => $model->status === 'pending'
                        ? '<span class="text-muted">Awaiting review</span>'
                        : function() use ($model) {
                            $info = '';
                            if ($model->reviewer) $info .= "Reviewed By: <b>{$model->reviewer->username}</b><br>";
                            if ($model->reviewed_at) $info .= "Reviewed At: " .
                                Yii::$app->formatter->asDatetime($model->reviewed_at, 'php:d M Y H:i') . '<br>';
                            if ($model->review_notes) $info .= "Notes:<br>" . nl2br(Html::encode($model->review_notes));
                            return $info ?: 'No review details.';
                        }
                ],
            ]
        ]); ?>
    </div>

</div>
