<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Company;
use app\models\Group;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\ArrayHelpers;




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
   

  
public function actionAddGroupUsers($group_id = null)
{
    $currentUser = Yii::$app->user->identity;
    $model = new \app\models\User();
    $auth = Yii::$app->authManager;

    // Roles you have in the system
    $roles = [
        'superadmin' => 'Super Admin',
        'bm' => 'Board Member',
        'Secretary' => 'Secretary',
        'bc' => 'Board Chair',
        'hod' => 'Head of Department',
        'cm' => 'Company Member',
        'dm' => 'Department Member',
        'admin' => 'Company Admin',
        'GroupAdmin' => 'Group Admin',
        'GroupMember' => 'Group Member'
    ];

    // Determine which group the user can add to
    if ($currentUser->isSuperAdmin()) {
        // Superadmin can add to any group
        $group_id = $group_id ?? null;
    } else {
        // Other users can only add to their own group
        $group_id = $currentUser->group_id;
    }

   if ($model->load(Yii::$app->request->post())) {

    // Assign group automatically
    $model->group_id = $model->group_id ?? $group_id;

    // Assign company and branch if applicable
    if ($currentUser->company_id) {
        $model->company_id = $currentUser->company_id; // same company as creator
    }
    // if ($currentUser->branch_id) {
    //     $model->branch_id = $currentUser->branch_id; // same branch as creator
    // }

    if (!$model->group_id) {
        Yii::$app->session->setFlash('error', 'Please select a group.');
        return $this->refresh();
    }

    // Hash password and generate auth key
    if (!empty($model->password)) {
        $model->setPassword($model->password);
        $model->generateAuthKey();
    }

    $model->status = 'active';

    if ($model->save(false)) {
        // Assign RBAC role
        if ($model->role_name) {
            $role = $auth->getRole($model->role_name);
            if ($role) {
                $auth->assign($role, $model->id);
            }
        }

        Yii::$app->session->setFlash('success', 'User created successfully.');
        return $this->redirect(['all-group-users', 'group_id' => $model->group_id]);
    }
}


    // For Superadmin: list all groups
    $groupList = [];
    if ($currentUser->isSuperAdmin()) {
        $groupList = \yii\helpers\ArrayHelper::map(\app\models\Group::find()->all(), 'id', 'name');
    }

    return $this->render('add-group-users', [
        'model' => $model,
        'roles' => $roles,
        'group_id' => $group_id,
        'groupList' => $groupList
    ]);
}




    /**
     * List all users of a specific group
     */
    public function actionAllGroupUsers($group_id)
    {
        $user = Yii::$app->user->identity;

        if (!Yii::$app->user->can('superadmin') && $user->group_id != $group_id) {
            throw new ForbiddenHttpException('You are not allowed to view this group.');
        }

        $users = User::find()->where(['group_id' => $group_id])->all();

        return $this->render('all-group-users', [
            'users' => $users,
            'group_id' => $group_id
        ]);
    }
   public function actionEditGroupUsers($id, $group_id = null)
{
    $model = User::findOne($id);
    if (!$model) {
        throw new NotFoundHttpException("User not found.");
    }

    $currentUser = Yii::$app->user->identity;

    // Only superadmin or group admins can edit
    if (!$currentUser->isSuperAdmin() && $currentUser->group_id != $model->group_id) {
        throw new ForbiddenHttpException("You are not allowed to edit this user.");
    }

    $roles = [
        'GroupAdmin' => 'Group Admin',
        'bm' => 'Board Member',
        'GroupMember' => 'Group Member',
        'admin' => 'Company Admin',
        'cm' => 'Company Member',
        'dm' => 'Department Member',
        'bc' => 'Board Chair',
        'hod' => 'Head of Department',
        'Secretary' => 'Secretary'
    ];

    if ($model->load(Yii::$app->request->post())) {

        // Hash password if entered
        if (!empty($model->password)) {
            $model->setPassword($model->password);
            $model->generateAuthKey();
        }

        if ($model->save(false)) {
            Yii::$app->session->setFlash('success', 'User updated successfully.');
            return $this->redirect(['all-group-users', 'group_id' => $model->group_id]);
        }
    }

    // Superadmin can see all groups
    $groupList = [];
    if ($currentUser->isSuperAdmin()) {
        $groupList = ArrayHelper::map(\app\models\Group::find()->all(), 'id', 'name');
    }

    return $this->render('edit-group-users', [
        'model' => $model,
        'roles' => $roles,
        'groupList' => $groupList,
        'group_id' => $model->group_id
    ]);
}

    /**
     * Delete Group User
     */
    public function actionDeleteGroupUser($id, $group_id = null)
    {
        $currentUser = Yii::$app->user->identity;
        $model = User::findOne($id);

        if (!$model) {
            Yii::$app->session->setFlash('error', 'User not found.');
            return $this->redirect(['all-group-users', 'group_id' => $group_id]);
        }

        if (!$currentUser->isSuperAdmin() && $model->group_id != $currentUser->group_id) {
            Yii::$app->session->setFlash('error', 'You cannot delete this user.');
            return $this->redirect(['all-group-users', 'group_id' => $currentUser->group_id]);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'User deleted successfully.');
        return $this->redirect(['all-group-users', 'group_id' => $model->group_id]);
    }
}
