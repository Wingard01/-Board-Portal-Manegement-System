<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Notification */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Notifications', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notification-view">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">
                            <div class="preview-icon <?= $model->getBgClass() ?> rounded-circle d-inline-flex align-items-center justify-content-center mr-2" style="width: 40px; height: 40px;">
                                <i class="<?= $model->getIconClass() ?> text-white"></i>
                            </div>
                            <?= Html::encode($this->title) ?>
                        </h4>
                        
                        <?= Html::a(
                            '<i class="mdi mdi-arrow-left mr-2"></i>Back to Notifications',
                            ['index'],
                            ['class' => 'btn btn-sm btn-secondary']
                        ) ?>
                    </div>

                    <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            'title',
                            'message:ntext',
                            [
                                'attribute' => 'type',
                                'value' => ucfirst($model->type),
                            ],
                            [
                                'attribute' => 'created_at',
                                'format' => ['datetime', 'php:Y-m-d H:i:s'],
                            ],
                            [
                                'attribute' => 'is_read',
                                'format' => 'raw',
                                'value' => $model->is_read 
                                    ? '<span class="badge badge-success">Read</span>' 
                                    : '<span class="badge badge-warning">Unread</span>',
                            ],
                        ],
                    ]) ?>

                    <div class="mt-3">
                        <?= Html::a(
                            '<i class="mdi mdi-delete mr-2"></i>Delete',
                            ['delete', 'id' => $model->id],
                            [
                                'class' => 'btn btn-danger',
                                'data-confirm' => 'Are you sure you want to delete this notification?',
                                'data-method' => 'post',
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>