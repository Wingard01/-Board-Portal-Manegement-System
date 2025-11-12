<?php
use app\models\Company;
use app\models\Users;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\AuthItem;

/* @var $roles array */
$roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();

$this->title = 'Update Company Member: ' . ($model->user ? $model->user->username : '');
$this->params['breadcrumbs'][] = ['label' => 'Company Members List', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Edit the details below to update the company member</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            ArrayHelper::map(Company::find()->all(), 'id', 'name'),
                            ['prompt' => 'Select Company', 'class' => 'form-select form-select-lg']
                        )->label('Company') ?>
                        <div class="form-text">
                            Assign the member to a company
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'user_id')->dropDownList(
                            ArrayHelper::map(Users::find()->all(), 'id', 'username'),
                            ['prompt' => 'Select User', 'class' => 'form-select form-select-lg']
                        )->label('User') ?>
                        <div class="form-text">
                            Select the user for this membership
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'role')->dropDownList(
                            ArrayHelper::map(AuthItem::find()->where(['type' => 1])->all(), 'name', 'name'),
                            ['prompt' => 'Select Role (optional)', 'class' => 'form-select form-select-lg']
                        )->label('Role') ?>
                        <div class="form-text">
                            Assign a role to this member (optional)
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>
                        <?= Html::submitButton(
                            '<i class="bi bi-pencil-square me-2 text-white"></i> Update Member',
                            ['class' => 'btn btn-primary btn-lg px-4', 'encode' => false]
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
