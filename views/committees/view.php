<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Committees */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Committees', 'url' => ['index', 'board_id' => $model->board_id]];
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.user-view h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.user-view .fa-user {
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
CSS;

$this->registerCss($css);

// Counts
$memberCount = $model->getCommitteeMembers()->count();
?>

<div class="committee-view">

    <h4><i class="fa fa-users"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <!-- Buttons -->
    <div class="mb-4 d-flex gap-2">

    <?= Html::a(
    '<i class="bi bi-arrow-left-circle-fill me-1"></i> Back',
    Yii::$app->request->referrer ?: ['index', 'board_id' => $model->board_id],
    ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]
) ?>

        <?= Html::a(
            '<i class="bi bi-pencil-square me-1"></i> Update',
            ['edit', 'id' => $model->id],
            ['class' => 'btn btn-warning-custom btn-custom']
        ) ?>

        <?= Html::a(
            '<i class="bi bi-trash-fill me-1"></i> Delete',
            ['delete', 'id' => $model->id],
            [
                'class' => 'btn btn-danger-custom btn-custom',
                'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
            ]
        ) ?>

    </div>

    <!-- Table -->
    <table class="detail-table">

        <tr>
            <td class="label">Committee Name:</td>
            <td class="value"><?= Html::encode($model->name) ?></td>
        </tr>

        <tr>
            <td class="label">Company:</td>
            <td class="value"><?= $model->company ? Html::encode($model->company->name) : '-' ?></td>
        </tr>

        <tr>
            <td class="label">Board:</td>
            <td class="value">
                <?php if ($model->board): ?>
                    <?= Html::a(
                        Html::encode($model->board->name),
                        ['/boards/view', 'id' => $model->board->id],
                        ['class' => 'text-decoration-underline']
                    ) ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>

        <tr>
            <td class="label">Members:</td>
            <td class="value">
                <?= Html::a(
                    $memberCount . ' Member(s)',
                    ['/committee-members/index', 'committee_id' => $model->id],
                    ['class' => 'text-decoration-underline']
                ) ?>
            </td>
        </tr>

        <tr>
            <td class="label">Status:</td>
            <td class="value"><?= Html::encode($model->status) ?></td>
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