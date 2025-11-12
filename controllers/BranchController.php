<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Company;

class BranchController extends Controller
{
    public function actionDashboard($id)
    {
        $branch = Company::findOne($id);

        if (!$branch) {
            throw new \yii\web\NotFoundHttpException("Branch not found.");
        }

        return $this->render('dashboard', [
            'branch' => $branch,
        ]);
    }
}
