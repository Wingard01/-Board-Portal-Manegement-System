<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Select Company';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="text-center mb-4">Select a Company to Continue</h3>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-danger">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                <div class="form-group">
                    <label for="company">Company</label>
                    <select name="company_id" id="company" class="form-control" required>
                        <option value="">-- Select Company --</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= $company->id ?>"><?= Html::encode($company->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block mt-3">Continue</button>
            </form>
        </div>
    </div>
</div>
