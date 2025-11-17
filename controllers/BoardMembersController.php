<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Boards;
use app\models\Users;
use app\models\BoardMembers;
use app\models\AuthItem;
use app\components\UserContextHelper;   // ← ADD THIS


class BoardMembersController extends ScopedBaseController
{

    /**
     * List all board members
     */


    public function actionIndex()
    {
        $query = BoardMembers::find()->joinWith(['board b']);

        $user = Yii::$app->user->identity;

        if (!$user->isSuperAdmin()) {
            $companyId = $this->getUserCompanyId();
            $query->andWhere(['b.company_id' => $companyId]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'joined_at' => SORT_DESC,
                ],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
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
    
        $userCompany = null;
        $userGroup = null;
    
        if ($context['type'] === 'company') {
            $userCompany = $context['id'];
        } elseif ($context['type'] === 'group') {
            $userGroup = $context['id'];
        }
    
        // Fetch users dropdown scoped to context and exclude 'bm' role
        $usersQuery = Users::find();
        if ($userCompany) {
            $usersQuery->andWhere(['company_id' => $userCompany]);
        } elseif ($userGroup) {
            $usersQuery->andWhere(['group_id' => $userGroup]);
        }
    
        // Exclude users who already have 'bm' role
        $usersQuery->leftJoin('auth_assignment aa', 'aa.user_id::bigint = users.id')
                   ->andWhere(['or', ['aa.item_name' => null], ['<>', 'aa.item_name', 'bm']]);
    
        $users = $usersQuery->select(['username', 'id'])->indexBy('id')->column();
    
        // Fetch boards dropdown scoped to context
        $boardsQuery = Boards::find();
        if ($userCompany) {
            $boardsQuery->andWhere(['company_id' => $userCompany]);
        } elseif ($userGroup) {
            $boardsQuery->andWhere(['group_id' => $userGroup]);
        }
    
        $boards = $boardsQuery->select(['name', 'id'])->indexBy('id')->column();
    
        // Roles dropdown
        $roles = ['chair' => 'Chair', 'member' => 'Member', 'secretary' => 'Secretary'];
    
        // Load POST and save
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board member added successfully.');
            return $this->redirect(['index']);
        }
    
        return $this->render('add', [
            'model' => $model,
            'users' => $users,
            'boards' => $boards,
            'roles' => $roles,
        ]);
    }
    
    
    
    



    /**
     * Edit a board member
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        $companyId = $this->getUserCompanyId();

        // Ensure company admin cannot edit other company's member
        if (!$user->isSuperAdmin() && $model->board->company_id != $companyId) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to edit this board member.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update role
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }
            Yii::$app->session->setFlash('success', 'Board member updated successfully.');
            return $this->redirect(['index']);
        }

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
