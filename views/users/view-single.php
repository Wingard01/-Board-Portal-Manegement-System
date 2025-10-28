<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Users */
/* @var $currentUser app\models\Users */

$this->title = 'User Details: ' . $model->username;
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="mdi mdi-account-details"></i> User Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Username:</th>
                                    <td><?= Html::encode($model->username) ?></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?= Html::encode($model->email) ?></td>
                                </tr>
                                <tr>
                                    <th>Phone Number:</th>
                                    <td><?= Html::encode($model->phone_number ?: '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Residence:</th>
                                    <td><?= Html::encode($model->residence ?: '-') ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Company:</th>
                                    <td><?= $model->company ? Html::encode($model->company->name) : '-' ?></td>
                                </tr>
                                <tr>
                                    <th>Role:</th>
                                    <td>
                                        <span class="badge bg-primary"><?= $model->role_name ?: '-' ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Home District:</th>
                                    <td><?= Html::encode($model->home_district ?: '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Created At:</th>
                                    <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Next of Kin Information -->
                    <?php if ($model->next_of_kin_name || $model->next_of_kin_phone): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">Next of Kin Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Name:</th>
                                    <td><?= Html::encode($model->next_of_kin_name ?: '-') ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?= Html::encode($model->next_of_kin_phone ?: '-') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mt-4 text-end">
                        <?= Html::a('<i class="mdi mdi-arrow-left"></i> Back', 
                            $currentUser->isSuperAdmin() ? ['all-users'] : ['index'], 
                            ['class' => 'btn btn-secondary']
                        ) ?>
                        
                        <?php if (Yii::$app->user->can('user.update')): ?>
                            <?= Html::a('<i class="mdi mdi-pencil"></i> Update', 
                                ['update', 'id' => $model->id], 
                                ['class' => 'btn btn-warning ms-2']
                            ) ?>
                        <?php endif; ?>
                        
                        <?php if (Yii::$app->user->can('user.delete')): ?>
                            <?= Html::a('<i class="mdi mdi-delete"></i> Delete', 
                                ['delete', 'id' => $model->id], 
                                [
                                    'class' => 'btn btn-danger ms-2',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this user?',
                                        'method' => 'post',
                                    ],
                                ]
                            ) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>