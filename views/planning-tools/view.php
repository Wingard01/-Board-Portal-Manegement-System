<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */

$this->title = Html::encode($model->title);

$css = <<<CSS
.planning-tools-view h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.planning-tools-view .fa-clipboard-list {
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
    border-right: 1px solid white; /* vertical white line */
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
CSS;

$this->registerCss($css);
?>

<div class="planning-tools-view container-fluid py-4">

    <h4><i class="fa fa-clipboard-list"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2">
        <?= Html::a('<i class="bi bi-arrow-left-circle-fill me-1"></i> Back to List', 
            ['index'], 
            ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]) 
        ?>

        <?= Html::a('<i class="bi bi-pencil-square me-1"></i> Update', 
            ['update', 'id' => $model->id], 
            ['class' => 'btn btn-warning-custom btn-custom', 'encode' => false]) 
        ?>

        <?= Html::a('<i class="bi bi-trash-fill me-1"></i> Delete', 
            ['delete', 'id' => $model->id], 
            [
                'class' => 'btn btn-danger-custom btn-custom',
                'encode' => false,
                'data' => [
                    'confirm' => 'Are you sure you want to delete this plan?',
                    'method' => 'post',
                ],
            ]
        ) ?>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">Company:</td>
            <td class="value"><?= $model->company ? Html::encode($model->company->name) : 'N/A' ?></td>
        </tr>
        <tr>
            <td class="label">Department:</td>
            <td class="value"><?= $model->department ? Html::encode($model->department->name) : 'N/A' ?></td>
        </tr>
        <tr>
            <td class="label">Board Member:</td>
            <td class="value"><?= $model->boardMember ? Html::encode($model->boardMember->user->username) : 'N/A' ?></td>
        </tr>
        <tr>
            <td class="label">Title:</td>
            <td class="value"><?= Html::encode($model->title) ?></td>
        </tr>
        <tr>
            <td class="label">Description:</td>
            <td class="value"><?= nl2br(Html::encode($model->description)) ?></td>
        </tr>
        <tr>
            <td class="label">Start Date:</td>
            <td class="value"><?= Yii::$app->formatter->asDate($model->start_date) ?></td>
        </tr>
        <tr>
            <td class="label">End Date:</td>
            <td class="value"><?= Yii::$app->formatter->asDate($model->end_date) ?></td>
        </tr>
        <tr>
            <td class="label">Status:</td>
            <td class="value"><?= Html::encode($model->status) ?></td>
        </tr>
        <tr>
            <td class="label">Created By:</td>
            <td class="value"><?= $model->createdBy ? Html::encode($model->createdBy->username) : 'N/A' ?></td>
        </tr>
        <tr>
            <td class="label">Updated By:</td>
            <td class="value"><?= $model->updatedBy ? Html::encode($model->updatedBy->username) : 'N/A' ?></td>
        </tr>
        <tr>
            <td class="label">Created At:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
        </tr>
        <tr>
            <td class="label">Updated At:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></td>
        </tr>
    </table>

</div>
