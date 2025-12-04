<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $meeting app\models\Meetings */
/* @var $participants app\models\MeetingParticipant[] */

if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _participants.php');
}

// If participants is not passed, fetch it from the meeting model
if (!isset($participants)) {
    $participants = $meeting->participants;
}

$this->title = 'Participants';
?>

<?php
$css = <<<CSS
.participants-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10,12,14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.participants-card .fa-users {
    color: rgb(10,12,14);
    font-size: 0.8rem;
}
.participants-card .float-right .btn {
    margin-top: -2px;
}
.participants-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.participants-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.participants-card .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.participants-card .action-icon:hover {
    color: #0c47a1;
}
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.action-icon:hover {
    color: #155ab6 !important;
}
.participants-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}
.participants-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.participants-card .table {
    margin-bottom: 0;
}
.participants-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
}
.badge.bg-primary {
    background-color: #1a73e8 !important;
    font-size: 0.875rem;
}
CSS;
$this->registerCss($css);
?>

<div class="participants-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-users"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Participant', ['meeting-participants/create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <?php if (empty($participants)): ?>
        <div class="alert alert-info">
            No participants yet. Click "Add Participant" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <?= GridView::widget([
                'dataProvider' => new \yii\data\ArrayDataProvider([
                    'allModels' => $participants,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class' => 'table table-striped table-hover'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'user.username',
                        'header' => '<i class="fas fa-user"></i> User',
                        'value' => function($model) { 
                            return $model->user->username ?? '-'; 
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'attribute' => 'role_name',
                        'header' => '<i class="fas fa-user-tag"></i> Role (RBAC)',
                        'format' => 'raw',
                        'value' => function($model) {
                            $roleName = $model->role_name ?? '-';
                            $role = Yii::$app->authManager->getRole($roleName);
                            return '<span class="badge bg-primary">' . Html::encode($role ? $role->description : $roleName) . '</span>';
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', ['meeting-participants/update', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'Edit'
                                ]);
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', ['meeting-participants/delete', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this participant?',
                                        'method' => 'post'
                                    ]
                                ]);
                            }
                        ],
                        'header' => '<i class="fas fa-cog"></i> Actions',
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ]
                ],
            ]); ?>
        </div>
    <?php endif; ?>

</div>