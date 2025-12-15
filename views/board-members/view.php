<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\BoardMembers */

$this->title = 'Board Member Details: ' . Html::encode($model->user->username);

// CSS copied from user-view for identical styling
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
.user-view .fa-users {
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
    border-right: 1px solid white;
    vertical-align: top;
}
.detail-table td.value {
    padding: 12px 15px;
    color: #0a0c0e;
}
CSS;

$this->registerCss($css);
?>

<div class="user-view">

    <h4><i class="fa fa-users"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2">
        <?= Html::a(
            '<i class="bi bi-arrow-left-circle-fill me-1"></i> Back to list',
            ['index'],
            ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]
        )
        ?>

        <?= Html::a(
            '<i class="bi bi-pencil-square me-1"></i> Update',
            ['edit', 'id' => $model->id],
            ['class' => 'btn btn-warning-custom btn-custom', 'encode' => false]
        )
        ?>

        <?= Html::a(
            '<i class="bi bi-trash-fill me-1"></i> Delete',
            ['delete', 'id' => $model->id],
            [
                'class' => 'btn btn-danger-custom btn-custom',
                'encode' => false,
                'data' => [
                    'confirm' => 'Are you sure you want to delete this member?',
                    'method' => 'post',
                ],
            ]
        ) ?>
    </div>

    <table class="detail-table">

        <tr>
            <td class="label">ID:</td>
            <td class="value"><?= Html::encode($model->id) ?></td>
        </tr>

        <tr>
            <td class="label">Board:</td>
            <td class="value"><?= $model->board ? Html::encode($model->board->name) : '-' ?></td>
        </tr>

        <tr>
            <td class="label">User:</td>
            <td class="value">
    <?php if ($model->user): ?>
        <?= Html::a(
            Html::encode($model->user->username),
            ['/users/view', 'id' => $model->user->id],
            ['class' => 'text-primary', 'style' => 'font-weight:500; text-decoration:underline;']
        ) ?>
    <?php else: ?>
        -
    <?php endif; ?>
</td>

        </tr>

        <tr>
            <td class="label">Role (RBAC):</td>
            <td class="value"><?= Html::encode($model->getRoleName() ?: '-') ?></td>
        </tr>

        <tr>
            <td class="label">Joined At:</td>
            <td class="value">
                <?= $model->joined_at ? Yii::$app->formatter->asDatetime($model->joined_at) : '-' ?>
            </td>
        </tr>

        <tr>
            <td class="label">Updated At:</td>
            <td class="value">
                <?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at) : '-' ?>
            </td>
        </tr>

        <tr>
            <td class="label">Created By:</td>
            <td class="value"><?= $model->createdBy ? Html::encode($model->createdBy->username) : '-' ?></td>
        </tr>

        <tr>
            <td class="label">Updated By:</td>
            <td class="value"><?= $model->updatedBy ? Html::encode($model->updatedBy->username) : '-' ?></td>
        </tr>

    </table>

</div>