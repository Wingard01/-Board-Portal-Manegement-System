<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Company;
use yii\web\NotFoundHttpException;

class BranchController extends CompanyBaseController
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

    //adding a branch of a subsidiary company
    public function actionAddBranch($company_id)
    {
        $parentCompany = Company::findOne($company_id);
        if (!$parentCompany) {
            throw new NotFoundHttpException('Parent company not found.');
        }

        $model = new Company();
        $model->parent_id = $parentCompany->id; // prefill parent
        $model->group_id = $parentCompany->group_id; // prefill group

        if ($model->load(Yii::$app->request->post())) {
            // Keep the parent_id and group_id after form load
            $model->parent_id = $parentCompany->id;
            $model->group_id = $parentCompany->group_id;
            
            // Validate first
            if ($model->validate()) {
                if ($model->save(false)) { // save without validation since we already validated
                    Yii::$app->session->setFlash('success', 'Branch added successfully.');

                    $redirectUrl = $parentCompany->group_id
                        ? ['group/index', 'group_id' => $parentCompany->group_id]
                        : ['company/index'];

                    return $this->redirect($redirectUrl);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to save branch.');
                }
            } else {
                // Show validation errors
                Yii::$app->session->setFlash('error', 'Validation failed: ' . json_encode($model->errors));
            }
        }

        return $this->render('add-branch', [
            'model' => $model,
            'parentCompany' => $parentCompany,
        ]);
    }
}