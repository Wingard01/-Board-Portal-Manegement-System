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


    public function actionDashboard($group_id)
    {
        $group = Group::findOne($group_id);
        if (!$group) {
            throw new NotFoundHttpException('Group not found.');
        }

        // 🧩 Fetch all companies under this group
        $companies = Company::find()->where(['group_id' => $group_id])->all();
        $companyIds = array_column($companies, 'id');

        // -----------------------------
        // 📊 DASHBOARD STATS
        // -----------------------------

        $totalCompanies = count($companies);
        $totalMembers = 0;
        $totalCommittees = 0;
        $totalResolutions = 0;

        if (!empty($companyIds)) {
            $totalMembers = \app\models\CompanyMember::find()
                ->where(['company_id' => $companyIds])
                ->count();

            $totalCommittees = \app\models\Committees::find()
                ->where(['company_id' => $companyIds])
                ->count();

            $totalResolutions = \app\models\Resolutions::find()
                ->joinWith('meeting')
                ->where(['meetings.company_id' => $companyIds])
                ->count();
        }

        // -----------------------------
        // 🧮 Meeting Stats
        // -----------------------------
        $meetingStats = [
            'monthly' => \app\models\Meetings::find()
                ->where(['company_id' => $companyIds])
                ->andWhere(['>=', 'start_time', date('Y-m-01')])
                ->count(),
            'pending' => \app\models\Meetings::find()
                ->where(['company_id' => $companyIds, 'status' => 'Pending'])
                ->count(),
        ];

        // -----------------------------
// 📝 Resolution Stats
// -----------------------------
$resolutionStats = [
    'approved' => \app\models\Resolutions::find()
        ->joinWith('meeting')
        ->where(['meetings.company_id' => $companyIds, 'resolutions.status' => 'Approved'])
        ->count(),
    'pending' => \app\models\Resolutions::find()
        ->joinWith('meeting')
        ->where(['meetings.company_id' => $companyIds, 'resolutions.status' => 'Pending'])
        ->count(),
    'rejected' => \app\models\Resolutions::find()
        ->joinWith('meeting')
        ->where(['meetings.company_id' => $companyIds, 'resolutions.status' => 'Rejected'])
        ->count(),
    'urgent' => \app\models\Resolutions::find()
        ->joinWith('meeting')
        ->where(['meetings.company_id' => $companyIds, 'resolutions.priority' => 'Urgent'])
        ->count(),
];


        // -----------------------------
        // 📝 Committee Stats
        // -----------------------------
        $committeeStats = [
            'total'  => $totalCommittees,
            'active' => \app\models\Committees::find()
                ->where(['company_id' => $companyIds, 'status' => 'Active'])
                ->count(),
        ];

        // -----------------------------
        // 📝 Task Stats (dummy data)
        // -----------------------------
        $taskStats = [
            'active' => 12,           // example: 12 active tasks
            'completion_rate' => 75,  // example: 75% complete
        ];

        // -----------------------------
        // 📈 Placeholder performance stats
        // -----------------------------
        $committeePerformance = [
            ['name' => 'Audit Committee', 'performance' => 80],
            ['name' => 'Finance Committee', 'performance' => 70],
            ['name' => 'Risk Committee', 'performance' => 60],
        ];

        // -----------------------------
        // 🧮 Group Overview
        // -----------------------------
        $stats = [
            'total_companies'      => $totalCompanies ?? 0,
            'total_branches'       => $totalBranches ?? 0,
            'total_board_members'  => $totalMembers ?? 0,
            'committees'           => $totalCommittees ?? 0,
            'resolutions'          => $totalResolutions ?? 0,
        ];

        // Render the group dashboard
        return $this->render('dashboard', [
            'group'                => $group,
            'stats'                => $stats,
            'committeePerformance' => $committeePerformance,
            'meetingStats'         => $meetingStats,
            'resolutionStats'      => $resolutionStats,
            'committeeStats'       => $committeeStats,
            'taskStats'            => $taskStats,
        ]);
    }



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



    public function actionDash()
    {
        return $this->render('dashboard', []);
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
