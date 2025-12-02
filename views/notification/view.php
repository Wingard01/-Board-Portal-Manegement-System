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
                            <i class="<?= $model->getIconClass() ?> mr-2"></i>
                            <?= Html::encode($this->title) ?>
                        </h4>
                        
                        <div>
                            <?= Html::a(
                                '<i class="mdi mdi-arrow-left mr-2"></i>Back',
                                ['index'],
                                ['class' => 'btn btn-secondary']
                            ) ?>
                            
                            <?php if ($model->link): ?>
                                <?= Html::a(
                                    '<i class="mdi mdi-open-in-new mr-2"></i>Go to Item',
                                    $model->link,
                                    ['class' => 'btn btn-primary']
                                ) ?>
                            <?php endif; ?>
                            
                            <?= Html::a(
                                '<i class="mdi mdi-delete"></i>',
                                ['delete', 'id' => $model->id],
                                [
                                    'class' => 'btn btn-danger',
                                    'title' => 'Delete',
                                    'data-confirm' => 'Are you sure you want to delete this notification?',
                                    'data-method' => 'post',
                                ]
                            ) ?>
                        </div>
                    </div>

                    <div class="notification-content p-4 bg-light rounded">
                        <div class="mb-3">
                            <span class="badge <?= str_replace('bg-', 'badge-', $model->getBgClass()) ?> mr-2">
                                <?= ucfirst($model->type) ?>
                            </span>
                            
                            <?php if ($model->is_read): ?>
                                <span class="badge badge-secondary">
                                    <i class="mdi mdi-check"></i> Read
                                </span>
                            <?php else: ?>
                                <span class="badge badge-danger">
                                    <i class="mdi mdi-bell"></i> Unread
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="message-content">
                            <p class="lead mb-2"><?= Html::encode($model->message) ?></p>
                        </div>
                        
                        <hr>
                        
                        <div class="text-muted small">
                            <i class="mdi mdi-clock mr-1"></i>
                            <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                            (<?= Yii::$app->formatter->asRelativeTime($model->created_at) ?>)
                            
                            <?php if ($model->read_at): ?>
                                <br>
                                <i class="mdi mdi-check-circle mr-1"></i>
                                Read on <?= Yii::$app->formatter->asDatetime($model->read_at) ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($model->link): ?>
                        <div class="mt-4 text-center">
                            <?= Html::a(
                                '<i class="mdi mdi-arrow-right-circle mr-2"></i>View Related Item',
                                $model->link,
                                ['class' => 'btn btn-lg btn-primary']
                            ) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>