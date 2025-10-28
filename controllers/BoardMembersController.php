<?php

namespace app\controllers;

use Yii;
use app\models\Boards;
use app\models\Users;
use app\models\BoardMembers;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\AuthItem;
 use yii\data\ActiveDataProvider;

class BoardMembersController extends CompanyBaseController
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
        $user = Yii::$app->user->identity;
        $companyId = $this->getUserCompanyId();
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Assign role to the user
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }
    
            Yii::$app->session->setFlash('success', 'Board member added successfully.');
            return $this->redirect(['index']);
        }
    
        // Boards filtering
        if ($user->isSuperAdmin()) {
            $boards = Boards::find()->select(['name', 'id'])->indexBy('id')->column();
            $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        } else {
            $boards = Boards::find()
                ->where(['company_id' => $companyId])
                ->select(['name', 'id'])->indexBy('id')->column();
    
            // You might also want to limit users to those in the same company
            $users = Users::find()
                ->where(['company_id' => $companyId])
                ->select(['username', 'id'])->indexBy('id')->column();
        }
    
        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();
    
        return $this->render('add', [
            'model' => $model,
            'boards' => $boards,
            'users' => $users,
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