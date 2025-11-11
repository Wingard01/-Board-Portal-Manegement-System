<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Company;
use app\models\Group;
use yii\data\ActiveDataProvider;




class GroupController extends Controller
{
    /**
     * Add a new group
     */
    public function actionAddGroup()
    {
        $model = new Group();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Redirect to add company immediately, passing the newly created group ID
            return $this->redirect(['company/add-subsidiary-company', 'group_id' => $model->id]);
        }

        return $this->render('add-group', [
            'model' => $model,
        ]);
    }

    /**
     * Display all companies under a group
     */
    public function actionIndex($group_id)
    {
        // Ensure the group exists
        $group = Group::findOne($group_id);
        if (!$group) {
            throw new NotFoundHttpException('Group not found.');
        }

        // Fetch all companies under this group, including their parent relationships
        $companies = Company::find()
            ->where(['group_id' => $group_id])
            ->orderBy(['parent_id' => SORT_ASC, 'name' => SORT_ASC])
            ->with(['parentCompany']) // eager load relation
            ->all();

        return $this->render('index', [
            'companies' => $companies,
            'group' => $group,
        ]);
    }

    public function actionAllGroups()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Group::find()->orderBy(['name' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 10, // adjust as needed
            ],
        ]);

        return $this->render('all-groups', [
            'dataProvider' => $dataProvider,
        ]);
    }



    public function actionDashboard($group_id)
    {
        // 1️⃣ Get the group record
        $group = Group::findOne($group_id);
        if (!$group) {
            throw new NotFoundHttpException('Group not found.');
        }

        // 2️⃣ Fetch related data
        $companies = Company::find()->where(['group_id' => $group_id])->all();
        $totalCompanies = count($companies);

        // Optional: if companies have members or meetings, you can add aggregated counts here
        $totalMembers = 0;
        $totalMeetings = 0;

        foreach ($companies as $company) {
            if (method_exists($company, 'getMembersCount')) {
                $totalMembers += $company->getMembersCount();
            }
            if (method_exists($company, 'getMeetingsCount')) {
                $totalMeetings += $company->getMeetingsCount();
            }
        }

        // 3️⃣ Get recent companies (subsidiaries)
        $recentCompanies = Company::find()
            ->where(['group_id' => $group_id])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(5)
            ->all();

        // 4️⃣ Render the dashboard view
        return $this->render('dashboard', [
            'group' => $group,
            'companies' => $companies,
            'recentCompanies' => $recentCompanies,
            'totalCompanies' => $totalCompanies,
            'totalMembers' => $totalMembers,
            'totalMeetings' => $totalMeetings,
        ]);
    }


    /**
     * Edit a group
     */
    public function actionEdit($group_id)
    {
        $model = Group::findOne($group_id);
        if (!$model) {
            throw new NotFoundHttpException('Group not found.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Group updated successfully.');
            return $this->redirect(['all-groups']);
        }

        return $this->render('edit', [
            'model' => $model,
        ]);
    }

    /**
     * Delete a group
     */
    public function actionDelete($group_id)
    {
        $model = Group::findOne($group_id);
        if (!$model) {
            throw new NotFoundHttpException('Group not found.');
        }

        // Optional: prevent deletion if the group has companies
        if ($model->getCompanies()->exists()) {
            Yii::$app->session->setFlash('error', 'Cannot delete a group with companies.');
            return $this->redirect(['all-groups']);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Group deleted successfully.');
        return $this->redirect(['all-groups']);
    }
}
