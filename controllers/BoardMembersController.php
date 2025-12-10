<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Boards;
use app\models\Users;
use app\models\BoardMembers;
use app\models\AuthItem;
use app\models\Company;

class BoardMembersController extends CompanyBaseController
{
    /**
     * List all board members
     */
   /**
 * List all board members
 */
public function actionIndex()
{
    $companyId = $this->getUserCompanyId();
    $accessibleCompanyIds = [$companyId];

    // Add subsidiaries if any
    if ($companyId) {
        $userCompany = Company::findOne($companyId);
        foreach ($userCompany->subsidiaries as $child) {
            $accessibleCompanyIds[] = $child->id;
        }
    }

    $query = BoardMembers::find()->joinWith('board b'); // Use 'board' singular, add alias 'b'

    if (!$companyId) {
        // superadmin sees all
    } else {
        // Use the alias 'b' for the joined board table
        $query->andWhere(['b.company_id' => $accessibleCompanyIds]);
    }

    // First board in accessible scope (used for prefill)
    $boardIdQuery = Boards::find();
    if ($companyId) {
        $boardIdQuery->andWhere(['company_id' => $accessibleCompanyIds]);
    }
    $boardId = $boardIdQuery->select('id')->scalar();

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => ['pageSize' => 20],
        'sort' => ['defaultOrder' => ['joined_at' => SORT_DESC]],
    ]);

    return $this->render('index', [
        'dataProvider' => $dataProvider,
        'boardId' => $boardId,
    ]);
}
    /**
     * Add a new board member
     */
    /**
 * Add a new board member
 */
public function actionAdd($board_id = null, $next = null)
{
    $model = new BoardMembers();
    
    if ($board_id) {
        $model->board_id = $board_id;
    }
    
    // Get all accessible company IDs
    $companyId = $this->getUserCompanyId();
    $accessibleCompanyIds = [$companyId];
    if ($companyId) {
        $userCompany = \app\models\Company::findOne($companyId);
        foreach ($userCompany->subsidiaries as $child) {
            $accessibleCompanyIds[] = $child->id;
        }
    }
    
    // Boards dropdown
    $boards = Boards::find()
        ->where(['company_id' => $accessibleCompanyIds])
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();
    
    // Users dropdown
    $users = Users::find()
        ->where(['company_id' => $accessibleCompanyIds])
        ->select(['username', 'id'])
        ->indexBy('id')
        ->column();
    
    // Load form
    if (Yii::$app->request->isPost) {
    
        $post = Yii::$app->request->post('BoardMembers');
    
        $boardId = $post['board_id'] ?? null;
        $selectedUsers = $post['user_id'] ?? [];  // NOW AN ARRAY
    
        if ($boardId && is_array($selectedUsers) && !empty($selectedUsers)) {
    
            foreach ($selectedUsers as $userId) {
    
                $bm = new BoardMembers();
                $bm->board_id = $boardId;
                $bm->user_id = $userId;
    
                // skip duplicate entries
                if (!BoardMembers::find()
                    ->where(['board_id' => $boardId, 'user_id' => $userId])
                    ->exists()) {
                    $bm->save(false);
                }
            }
    
            Yii::$app->session->setFlash('success', 'Board members added successfully.');
    
            // Check if there's a next step
            if ($next === 'committee') {
                return $this->redirect([
                    'committees/create',  // Changed from 'add' to 'create'
                    'board_id' => $boardId,
                    'next' => 'committee-members'
                ]);
            }
    
            return $this->redirect(['committees/create']);
        }
    }
    
    return $this->render('add', [
        'model' => $model,
        'boards' => $boards,
        'users' => $users,
        'next' => $next, // Pass next parameter to view
    ]);
}
    
    /**
     * Edit a board member
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $companyId = $this->getUserCompanyId();
        $user = Yii::$app->user->identity;

        // Check access
        if (!$user->isSuperAdmin()) {
            $this->checkCompanyAccess($model->board->company_id);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update role
            if (!empty($model->role)) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) Yii::$app->authManager->assign($role, $model->user_id);
            }

            Yii::$app->session->setFlash('success', 'Board member updated successfully.');
            return $this->redirect(['index']);
        }

        // Boards dropdown
        $boardsQuery = Boards::find();
        if (!$user->isSuperAdmin()) {
            $accessibleCompanyIds = [$companyId];
            $userCompany = Company::findOne($companyId);
            foreach ($userCompany->subsidiaries as $child) {
                $accessibleCompanyIds[] = $child->id;
            }
            $boardsQuery->andWhere(['company_id' => $accessibleCompanyIds]);
        }
        $boards = $boardsQuery->select(['name', 'id'])->indexBy('id')->column();

        // Users dropdown
        $usersQuery = Users::find();
        if (!$user->isSuperAdmin()) {
            $usersQuery->andWhere(['company_id' => $accessibleCompanyIds]);
        }
        $users = $usersQuery->select(['username', 'id'])->indexBy('id')->column();

        $roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();

        return $this->render('edit', [
            'model' => $model,
            'boards' => $boards,
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * View a board member
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $companyId = $this->getUserCompanyId();

        if (!$companyId) {
            // superadmin sees all
        } else {
            $this->checkCompanyAccess($model->board->company_id);
        }

        return $this->render('view', ['model' => $model]);
    }

    /**
     * Delete a board member
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->board->company_id);
        $model->delete();
        return $this->redirect(['index']);
    }

    /**
     * Find model helper
     */
    protected function findModel($id)
    {
        if (($model = BoardMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Board member not found.');
    }
}
