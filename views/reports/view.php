<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\CompanyReport;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index', 'company_id' => $model->company_id]];
$this->params['breadcrumbs'][] = ['label' => 'Submissions', 'url' => ['submissions', 'company_id' => $model->company_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .page-header {
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0a0c0e;
        margin-bottom: 0;
    }
    .icon-circle {
        background: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .icon-circle i {
        font-size: 12px;
        color: #000;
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
    }
    .quick-actions .list-group-item {
        display: flex;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
    }
</style>

<div class="card-modern">
    <h4 class="page-header">
        <span class="icon-circle"><i class="fa fa-file-alt"></i></span>
        <?= Html::encode($this->title) ?>
    </h4>
    <hr class="double-line">

    <div class="mb-3 d-flex gap-2 flex-wrap">
        <?php if ($model->file_path): ?>
            <?= Html::a('<i class="fa fa-download"></i> Download', ['download', 'id' => $model->id], ['class' => 'btn btn-primary btn-modern']) ?>
        <?php endif; ?>

        <?php if (Yii::$app->user->can('reviewReports')): ?>
            <?= Html::a('<i class="fa fa-edit"></i> Update Status', ['update-status', 'id' => $model->id], ['class' => 'btn btn-primary btn-modern']) ?>
        <?php endif; ?>

        <?= Html::a('<i class="fa fa-list"></i> Back to List', ['submissions', 'company_id' => $model->company_id], ['class' => 'btn btn-primary btn-modern']) ?>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card-modern">
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        [
                            'attribute' => 'title',
                            'format' => 'raw',
                            'value' => function($model) {
                                return '<h4>' . Html::encode($model->title) . '</h4>';
                            }
                        ],
                        [
                            'label' => 'Report Type',
                            'value' => function($model) {
                                return CompanyReport::getReportTypeOptions()[$model->report_type] ?? $model->report_type;
                            }
                        ],
                        [
                            'label' => 'Source',
                            'value' => function($model) {
                                return $model->getSourceName();
                            }
                        ],
                        [
                            'label' => 'Description',
                            'value' => function($model) {
                                return $model->description ?: '<span class="text-muted">No description provided</span>';
                            },
                            'format' => 'html'
                        ],
                        [
                            'label' => 'Report Period',
                            'value' => function($model) {
                                $period = '';
                                if ($model->report_period_start) {
                                    $period .= Yii::$app->formatter->asDate($model->report_period_start, 'php:d M Y');
                                }
                                if ($model->report_period_end) {
                                    $period .= ' to ' . Yii::$app->formatter->asDate($model->report_period_end, 'php:d M Y');
                                }
                                return $period ?: 'Not specified';
                            }
                        ],
                        [
                            'label' => 'Submitted By',
                            'value' => function($model) {
                                return $model->uploader ? $model->uploader->username . ' on ' . 
                                       Yii::$app->formatter->asDatetime($model->upload_date, 'php:d M Y H:i') : 
                                       Yii::$app->formatter->asDatetime($model->upload_date, 'php:d M Y H:i');
                            }
                        ],
                        [
                            'attribute' => 'status',
                            'format' => 'raw',
                            'value' => function($model) {
                                $statusColors = [
                                    'pending' => 'warning',
                                    'reviewed' => 'info',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'archived' => 'secondary'
                                ];
                                $color = $statusColors[$model->status] ?? 'secondary';
                                return '<span class="badge badge-' . $color . '">' . 
                                       (CompanyReport::getStatusOptions()[$model->status] ?? $model->status) . 
                                       '</span>';
                            }
                        ],
                        [
                            'label' => 'Review Information',
                            'value' => function($model) {
                                if ($model->status != 'pending') {
                                    $info = '';
                                    if ($model->reviewer) {
                                        $info .= 'Reviewed by: ' . $model->reviewer->username . '<br>';
                                    }
                                    if ($model->reviewed_at) {
                                        $info .= 'Date: ' . Yii::$app->formatter->asDatetime($model->reviewed_at, 'php:d M Y H:i') . '<br>';
                                    }
                                    if ($model->review_notes) {
                                        $info .= 'Notes: ' . nl2br(Html::encode($model->review_notes));
                                    }
                                    return $info ?: 'No review details available';
                                }
                                return 'Awaiting review';
                            },
                            'format' => 'html',
                            'visible' => $model->status != 'pending'
                        ],
                    ],
                ]) ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-modern text-center">
                <h5 class="mb-3">File Information</h5>
                <?php if ($model->file_path): ?>
                    <?php
                    $ext = pathinfo($model->original_filename, PATHINFO_EXTENSION);
                    $icon = 'fa-file';
                    $color = 'text-primary';
                    if (in_array($ext, ['pdf'])) { $icon = 'fa-file-pdf'; $color = 'text-danger'; }
                    elseif (in_array($ext, ['doc', 'docx'])) { $icon = 'fa-file-word'; $color = 'text-primary'; }
                    elseif (in_array($ext, ['xls', 'xlsx'])) { $icon = 'fa-file-excel'; $color = 'text-success'; }
                    elseif (in_array($ext, ['ppt', 'pptx'])) { $icon = 'fa-file-powerpoint'; $color = 'text-warning'; }
                    ?>
                    <div class="mb-3"><i class="fa <?= $icon ?> fa-5x <?= $color ?>"></i></div>
                    <h5><?= Html::encode($model->original_filename) ?></h5>
                    <div class="text-muted mb-3"><?= Yii::$app->formatter->asShortSize($model->file_size) ?> • <?= strtoupper($ext) ?> File</div>
                    <?= Html::a('<i class="fa fa-download"></i> Download File', ['download', 'id' => $model->id], ['class' => 'btn btn-primary btn-block btn-modern']) ?>
                    <?= Html::a('<i class="fa fa-eye"></i> Preview', Yii::getAlias('@web') . $model->file_path, ['class' => 'btn btn-primary btn-block btn-modern mt-2', 'target' => '_blank']) ?>
                <?php else: ?>
                    <div class="mb-3"><i class="fa fa-file fa-5x text-muted"></i></div>
                    <h5 class="text-muted">No File Attached</h5>
                <?php endif; ?>
            </div>

            <div class="card-modern mt-4">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="list-group quick-actions">
                    <?= Html::a('<i class="fa fa-upload"></i> Submit Another Report', ['submit', 'company_id' => $model->company_id], ['class' => 'list-group-item list-group-item-action']) ?>
                    <?= Html::a('<i class="fa fa-copy"></i> Duplicate This Report', ['submit', 'company_id' => $model->company_id, 'duplicate' => $model->id], ['class' => 'list-group-item list-group-item-action']) ?>
                    <?php if (Yii::$app->user->can('manageReports')): ?>
                        <?= Html::a('<i class="fa fa-trash"></i> Delete Report', ['delete', 'id' => $model->id], ['class' => 'list-group-item list-group-item-action text-danger','data'=>['confirm'=>'Are you sure you want to delete this report?','method'=>'post']]) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
