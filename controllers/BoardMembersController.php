<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Boards;
use app\models\Users;
use app\models\BoardMembers;
use app\models\AuthItem;
use app\components\UserContextHelper;   // ← ADD THIS


class BoardMembersController extends CompanyBaseController
{

    /**
     * List all board members
     */


    public function actionIndex()
    {
        // Base query with board join
        $query = BoardMembers::find()->joinWith(['board b']);

        // Get user context (from ScopedBaseController)
        $ctx = $this->context;

        if ($ctx['type'] !== 'superadmin') {
            if ($ctx['type'] === 'company' || $ctx['type'] === 'branch') {
                $query->andWhere(['b.company_id' => $ctx['id']]);
            } elseif ($ctx['type'] === 'group') {
                $query->andWhere(['b.group_id' => $ctx['id']]);
            }
        }

        // Get first board ID in the current context to prefill "Add Member"
        $boardQuery = \app\models\Boards::find();
        if ($ctx['type'] === 'company' || $ctx['type'] === 'branch') {
            $boardQuery->andWhere(['company_id' => $ctx['id']]);
        } elseif ($ctx['type'] === 'group') {
            $boardQuery->andWhere(['group_id' => $ctx['id']]);
        }
        $boardId = $boardQuery->select('id')->scalar(); // returns first board ID or null

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['joined_at' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'boardId' => $boardId, // pass board ID to view
        ]);
    }



    /**
     * Add a new board member
     */
    public function actionAdd()
    {
        $model = new BoardMembers();

        // Determine user context
        $context = UserContextHelper::getCurrentContext();
        $userCompany = $context['type'] === 'company' ? $context['id'] : null;
        $userGroup   = $context['type'] === 'group' ? $context['id'] : null;

        // Boards scoped to context
        $boardsQuery = Boards::find();
        if ($userCompany) {
            $boardsQuery->andWhere(['company_id' => $userCompany]);
        } elseif ($userGroup) {
            $boardsQuery->andWhere(['group_id' => $userGroup]);
        }
        $boards = $boardsQuery->select(['name', 'id'])->indexBy('id')->column();

        // Prefill board_id if only one board exists
        if (count($boards) === 1) {
            $model->board_id = key($boards);
        }

        // Users dropdown scoped to context, exclude existing 'bm' role
        $usersQuery = Users::find();
        if ($userCompany) {
            $usersQuery->andWhere(['company_id' => $userCompany]);
        } elseif ($userGroup) {
            $usersQuery->andWhere(['group_id' => $userGroup]);
        }
        $usersQuery->leftJoin('auth_assignment aa', 'aa.user_id::bigint = users.id')
            ->andWhere(['or', ['aa.item_name' => null], ['<>', 'aa.item_name', 'bm']]);
        $users = $usersQuery->select(['username', 'id'])->indexBy('id')->column();

        // Load POST and save
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board member added successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('add', [
            'model' => $model,
            'boards' => $boards,
            'users' => $users,
        ]);
    }




    public function actionGetUserRole($id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        $user = \app\models\User::findOne($id);
        return $user ? $user->role_name : '';
    }





    /**
     * Edit a board member
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
    
        // Get context from ScopedBaseController
        $ctx = $this->context;
    
        // Determine company_id from context
        $companyId = null;
        if ($ctx['type'] === 'company' || $ctx['type'] === 'branch') {
            $companyId = $ctx['id'];
        } elseif ($ctx['type'] === 'group') {
            $companyId = $ctx['id'];
        }
    
        // SuperAdmin can edit anything; others restricted
        if (!$user->isSuperAdmin()) {
            if ($model->board->company_id != $companyId) {
                throw new ForbiddenHttpException('You are not allowed to edit this board member.');
            }
        }
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
    
            // Update role if needed
            if (!empty($model->role)) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }
    
            Yii::$app->session->setFlash('success', 'Board member updated successfully.');
            return $this->redirect(['index']);
        }
    
        // Dropdowns
        if ($user->isSuperAdmin()) {
            $boards = Boards::find()->select(['name', 'id'])->indexBy('id')->column();
            $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        } else {
            $boards = Boards::find()
                ->where(['company_id' => $companyId])
                ->select(['name', 'id'])->indexBy('id')->column();
    
            $users = Users::find()
                ->where(['company_id' => $companyId])
                ->select(['username', 'id'])->indexBy('id')->column();
        }
    
        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();
    
        return $this->render('edit', [
            'model' => $model,
            'boards' => $boards,
            'users' => $users,
            'roles' => $roles,
        ]);
    }
    

    public function actionView($id)
    {
        $model = $this->findModel($id);
    
        // Permission check based on ScopedBaseController context
        $ctx = $this->context;
    
        // Non-superadmin users must only view board members in their scope
        if ($ctx['type'] !== 'superadmin') {
    
            $allowedCompany = null;
    
            if ($ctx['type'] === 'company' || $ctx['type'] === 'branch') {
                $allowedCompany = $ctx['id'];
            } elseif ($ctx['type'] === 'group') {
                $allowedCompany = $ctx['id'];
            }
    
            // block access if outside their company/group/branch
            if (
                $model->board &&
                $model->board->company_id != $allowedCompany &&
                $model->board->group_id != $allowedCompany
            ) {
                throw new ForbiddenHttpException('You are not allowed to view this board member.');
            }
        }
    
        return $this->render('view', [
            'model' => $model,
        ]);
    }
    
    /**
     * Delete a board member
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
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
