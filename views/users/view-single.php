<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Users */
/* @var $currentUser app\models\Users */

$this->title = 'User Details: ' . Html::encode($model->username);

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
    border-right: 1px solid white; /* <-- adds vertical white line */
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

<div class="user-view">

    <h4><i class="fa fa-user"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2">
        <?= Html::a(
            '<i class="bi bi-arrow-left-circle-fill me-1"></i> Back to list',
            $currentUser->isSuperAdmin() ? ['all-users'] : ['index'],
            ['class' => 'btn btn-secondary-custom btn-custom', 'encode' => false]
        )
        ?>

        <?php if (Yii::$app->user->can('user.update')): ?>
            <?= Html::a(
                '<i class="bi bi-pencil-square me-1"></i> Update',
                ['update', 'id' => $model->id],
                ['class' => 'btn btn-warning-custom btn-custom', 'encode' => false]
            )
            ?>
        <?php endif; ?>

        <?php if (Yii::$app->user->can('user.delete')): ?>
            <?= Html::a(
                '<i class="bi bi-trash-fill me-1"></i> Delete',
                ['delete', 'id' => $model->id],
                [
                    'class' => 'btn btn-danger-custom btn-custom',
                    'encode' => false,
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this user?',
                        'method' => 'post',
                    ],
                ]
            ) ?>
        <?php endif; ?>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">First Name:</td>
            <td class="value"><?= Html::encode($model->first_name ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Last Name:</td>
            <td class="value"><?= Html::encode($model->last_name ?: '-') ?></td>
        </tr>

        <tr>
            <td class="label">Gender:</td>
            <td class="value"><?= Html::encode($model->gender ?: '-') ?></td>
        </tr>
        
        <tr>
            <td class="label">Username:</td>
            <td class="value"><?= Html::encode($model->username) ?></td>
        </tr>
        <tr>
            <td class="label">Email:</td>
            <td class="value"><?= Html::encode($model->email) ?></td>
        </tr>
        <tr>
            <td class="label">Phone Number:</td>
            <td class="value"><?= Html::encode($model->phone_number ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Company:</td>
            <td class="value"><?= $model->company ? Html::encode($model->company->name) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Role:</td>
            <td class="value"><?= Html::encode($model->role_name ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Residence:</td>
            <td class="value"><?= Html::encode($model->residence ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Home District:</td>
            <td class="value"><?= Html::encode($model->home_district ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">National ID (NIN):</td>
            <td class="value"><?= Html::encode($model->nin ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Next of Kin Name:</td>
            <td class="value"><?= Html::encode($model->next_of_kin_name ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Next of Kin Phone:</td>
            <td class="value"><?= Html::encode($model->next_of_kin_phone ?: '-') ?></td>
        </tr>
        <tr>
            <td class="label">Created By:</td>
            <td class="value">
                <?php
                $creator = \app\models\Users::findOne($model->created_by);
                echo $creator ? Html::encode($creator->getFullName()) : '-';
                ?>
            </td>
        </tr>

        <tr>
            <td class="label">Created At:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
        </tr>
    </table>

</div>