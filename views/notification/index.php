<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Notifications';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notification-index">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">
                            <i class="mdi mdi-bell mr-2"></i>
                            <?= Html::encode($this->title) ?>
                        </h4>
                        
                        <?php if ($dataProvider->getTotalCount() > 0): ?>
                            <?= Html::a(
                                '<i class="mdi mdi-check-all mr-2"></i>Mark All as Read',
                                ['mark-all-read'],
                                [
                                    'class' => 'btn btn-sm btn-primary',
                                    'id' => 'mark-all-read-btn',
                                    'data-method' => 'post',
                                ]
                            ) ?>
                        <?php endif; ?>
                    </div>

                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'tableOptions' => ['class' => 'table table-hover'],
                        'layout' => "{items}\n{pager}",
                        'columns' => [
                            [
                                'attribute' => 'created_at',
                                'format' => 'relativeTime',
                                'headerOptions' => ['style' => 'width: 150px'],
                                'contentOptions' => function ($model) {
                                    return ['class' => $model->isUnread() ? 'font-weight-bold' : ''];
                                },
                            ],
                            [
                                'attribute' => 'type',
                                'format' => 'raw',
                                'headerOptions' => ['style' => 'width: 80px'],
                                'value' => function ($model) {
                                    return '<div class="preview-icon ' . $model->getBgClass() . ' rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="' . $model->getIconClass() . ' text-white"></i>
                                    </div>';
                                },
                            ],
                            [
                                'attribute' => 'title',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $badge = $model->isUnread() ? ' <span class="badge badge-danger badge-sm ml-2">New</span>' : '';
                                    $title = '<strong>' . Html::encode($model->title) . '</strong>' . $badge;
                                    $message = '<div class="text-muted small">' . Html::encode($model->message) . '</div>';
                                    
                                    return $title . $message;
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'class' => $model->isUnread() ? 'bg-light' : '',
                                        'style' => $model->isUnread() ? 'border-left: 3px solid #007bff;' : '',
                                    ];
                                },
                            ],
                            [
                                'class' => 'yii\grid\ActionColumn',
                                'template' => '{view} {delete}',
                                'headerOptions' => ['style' => 'width: 80px'],
                                'buttons' => [
                                    'view' => function ($url, $model) {
                                        return Html::a(
                                            '<i class="mdi mdi-eye"></i>',
                                            ['notification/view', 'id' => $model->id],
                                            [
                                                'class' => 'btn btn-sm btn-info',
                                                'title' => 'View',
                                                'data-pjax' => '0',
                                            ]
                                        );
                                    },
                                    'delete' => function ($url, $model) {
                                        return Html::a(
                                            '<i class="mdi mdi-delete"></i>',
                                            ['delete', 'id' => $model->id],
                                            [
                                                'class' => 'btn btn-sm btn-danger',
                                                'title' => 'Delete',
                                                'data-confirm' => 'Are you sure you want to delete this notification?',
                                                'data-method' => 'post',
                                                'data-pjax' => '0',
                                            ]
                                        );
                                    },
                                ],
                            ],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Mark all as read button
    $('#mark-all-read-btn').on('click', function(e) {
        e.preventDefault();
        
        if (!confirm('Mark all notifications as read?')) {
            return;
        }
        
        $.ajax({
            url: $(this).attr('href'),
            type: 'POST',
            data: {
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            },
            error: function() {
                alert('Failed to mark notifications as read');
            }
        });
    });
JS
);
?>