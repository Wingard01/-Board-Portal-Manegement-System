<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\models\Company;
use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $roles array */

$this->title = 'Update User';
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user->identity;
$companyList = ArrayHelper::map(Company::find()->all(), 'id', 'name');
?>

<style>
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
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

    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    .icon-circle i {
        color: #000;
        font-size: 10px;
    }

    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        min-height: 100px;
    }

    label {
        font-weight: 700;
        color: #4b4a4aff;
        margin-bottom: 4px;
    }

    ::placeholder {
        color: #6c757d !important;
    }

    .btn-lg {
        height: 36px !important;
        padding: 4px 14px !important;
        font-size: 0.85rem !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }
</style>

<?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($model->getErrors() as $attributeErrors): ?>
                <?php foreach ($attributeErrors as $error): ?>
                    <li><?= Html::encode($error) ?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<div class="user-update">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-edit"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <?php $form = Bootstrap5ActiveForm::begin([
                'fieldConfig' => [
                    'labelOptions' => ['class' => 'fw-bold'],
                ]
            ]); ?>

            <!-- First + Last Name -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'first_name')->textInput(['placeholder' => 'Enter first name']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'last_name')->textInput(['placeholder' => 'Enter last name']) ?>
                </div>
            </div>

            <!-- Username + Email -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'username')->textInput(['placeholder' => 'Enter username']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Enter email']) ?>
                </div>
            </div>

            <!-- Phone + NIN -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'phone_number')->textInput(['placeholder' => 'Enter phone number']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'nin')->textInput(['placeholder' => 'Enter NIN']) ?>
                </div>
            </div>

            <!-- Residence + District -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'residence')->textInput(['placeholder' => 'Enter residence']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'home_district')->textInput(['placeholder' => 'Enter home district']) ?>
                </div>
            </div>

            <!-- Next of Kin -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'next_of_kin_name')->textInput(['placeholder' => 'Enter next of kin name']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'next_of_kin_phone')->textInput(['placeholder' => 'Enter next of kin phone']) ?>
                </div>
            </div>

            <!-- Company + Role -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?php if (count($allowedCompanies) > 1): ?>
                        <!-- Show dropdown if user has more than 1 allowed company -->
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $allowedCompanies,
                            ['prompt' => 'Select Company']
                        )->label('Company') ?>
                    <?php else: ?>
                        <!-- Otherwise show readonly field -->
                        <label>Company</label>
                        <input type="text" class="form-control"
                            value="<?= Html::encode($user->company->name ?? '') ?>" readonly>

                        <?= $form->field($model, 'company_id')
                            ->hiddenInput(['value' => $user->company_id])
                            ->label(false) ?>
                    <?php endif; ?>
                </div>


                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'role_name')->dropDownList(
                        ArrayHelper::map($roles, 'name', 'name'),
                        ['prompt' => 'Select Role']
                    )->label('Assign Role') ?>
                </div>
            </div>

            <!-- Gender -->
            <div class="row">
                <?= $form->field($model, 'gender')->dropDownList([
                    'Male' => 'Male',
                    'Female' => 'Female',
                    'Other' => 'Other',
                ], ['prompt' => 'Select Gender']) ?>
            </div>

            <!-- Buttons -->

            <div class="form-group d-flex">
                <?= Html::submitButton('Update User', [
                    'class' => 'btn btn-outline-primary'
                ]) ?>

                <?= Html::a(
                    'Cancel',
                    Yii::$app->request->referrer ?: ['index'],
                    ['class' => 'btn btn-outline-secondary']
                ) ?>

            </div>



            <?php Bootstrap5ActiveForm::end(); ?>

        </div>
    </div>
</div>