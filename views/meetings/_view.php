<?php
use yii\helpers\Html;
use yii\bootstrap5\Tabs;

/* @var $this yii\web\View */
/* @var $model app\models\Meetings */
/* @var $participants app\models\Participants[] */
/* @var $agendaItems app\models\AgendaItems[] */
/* @var $minutes app\models\Minutes[] */

$this->title = 'Meeting Details: ' . Html::encode($model->title);

$css = <<<CSS
.meeting-view h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.meeting-view .fa-calendar-alt {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* --- Double blue line header --- */
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 12px;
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

/* --- Buttons --- */
.btn-custom {
    font-size: 0.90rem;
    font-weight: 600;
    padding: 6px 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 6px;
    background-color: #fff !important;
}
.btn-secondary-custom {
    border: 2px solid #1a73e8;
    color: #1a73e8;
}
.btn-secondary-custom:hover {
    background-color: #1a73e8 !important;
    color: #fff !important;
}
.btn-warning-custom {
    border: 2px solid #f59e0b;
    color: #f59e0b;
}
.btn-warning-custom:hover {
    background-color: #f59e0b !important;
    color: #fff !important;
}
.btn-danger-custom {
    border: 2px solid #dc2626;
    color: #dc2626;
}
.btn-danger-custom:hover {
    background-color: #dc2626 !important;
    color: #fff !important;
}

/* --- Table Layout --- */
.detail-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
}
.detail-table tr:nth-child(even) {
    background-color: #f7f9fc;
}
.detail-table td.label {
    border-right: 1px solid white;
    width: 350px;
    font-weight: 600;
    color: #000;
    padding: 12px 20px 12px 15px;
    vertical-align: top;
}
.detail-table td.value {
    padding: 12px 15px;
    color: #0a0c0e;
}

/* --- Tabs Styling --- */
.nav-tabs .nav-link {
    border: 2px solid #1a73e8;
    color: #1a73e8;
    margin-right: 6px;
    border-radius: 6px;
    background-color: #fff;
    font-weight: 600;
    padding: 6px 14px;
}
.nav-tabs .nav-link.active {
    background-color: #1a73e8 !important;
    color: #fff !important;
}
CSS;

$this->registerCss($css);
?>

<div class="meeting-view">

    <h4><i class="fa fa-calendar-alt"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex flex-wrap gap-2">
        <?= Html::a('<i class="bi bi-arrow-left-circle-fill me-1"></i> Back to List', 
            ['index'], 
            ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]) ?>

        <?= Html::a('<i class="bi bi-pencil-square me-1"></i> Update Meeting', 
            ['update', 'id' => $model->id], 
            ['class' => 'btn btn-warning-custom btn-custom', 'encode' => false]) ?>

        <?= Html::a('<i class="bi bi-trash-fill me-1"></i> Delete Meeting', 
            ['delete', 'id' => $model->id],
            [
                'class' => 'btn btn-danger-custom btn-custom',
                'encode' => false,
                'data' => [
                    'confirm' => 'Are you sure you want to delete this meeting?',
                    'method' => 'post',
                ],
            ]) ?>
    </div>

    <!-- Tab Navigation -->
    <?= Tabs::widget([
        'items' => [
            [
                'label' => 'Meeting Details',
                'content' => '
                    <table class="detail-table">
                        <tr><td class="label">Title:</td><td class="value">' . Html::encode($model->title) . '</td></tr>
                        <tr><td class="label">Description:</td><td class="value">' . Html::encode($model->description ?: '-') . '</td></tr>
                        <tr><td class="label">Start Time:</td><td class="value">' . Yii::$app->formatter->asDatetime($model->start_time) . '</td></tr>
                        <tr><td class="label">End Time:</td><td class="value">' . Yii::$app->formatter->asDatetime($model->end_time) . '</td></tr>
                        <tr><td class="label">Location:</td><td class="value">' . Html::encode($model->location ?: '-') . '</td></tr>
                        <tr><td class="label">Recurring:</td><td class="value">' . Html::encode(ucfirst($model->recurring ?: "None")) . '</td></tr>
                        <tr><td class="label">Status:</td><td class="value">' . Html::encode(ucfirst($model->status ?: "-")) . '</td></tr>
                        <tr><td class="label">Created By:</td><td class="value">' . ($model->createdBy ? Html::encode($model->createdBy->username) : "-") . '</td></tr>
                        <tr><td class="label">Updated By:</td><td class="value">' . ($model->updatedBy ? Html::encode($model->updatedBy->username) : "-") . '</td></tr>
                    </table>
                ',
                'active' => true,
            ],
            [
                'label' => 'Agenda Items',
                'content' => $this->render('_agenda', [
                    'agendaItems' => $agendaItems,
                    'meeting' => $model, 
                ]),
            ],
            
            [
                'label' => 'Participants',
                'content' => $this->render('_participants', [
                    'participants' => $participants,
                    'meeting' => $model, 
                ]),
            ],
            
            [
                'label' => 'Minutes / Documents',
                'content' => $this->render('_minutes', [
                    'minutes' => $minutes,
                    'meeting' => $model,
                ]),
            ],

            [
                'label' => 'Resolutions',
                'content' => $this->render('_resolutions', [
                    'resolutions' => $resolutions,
                    'meeting' => $model,
                ]),
            ],
            [
                'label' => 'Action Items',
                'content' => $this->render('_actions', [
                    'actions' => $actionItems,
                    'meeting' => $model,
                ]),
            ],
        ],
        'options' => ['class' => 'mb-4'],
    ]); ?>

</div>
