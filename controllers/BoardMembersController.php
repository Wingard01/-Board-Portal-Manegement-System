<?php

namespace app\controllers;

use Yii;
use app\models\Boards;
use app\models\Users;
use app\models\BoardMembers;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\AuthItem;

class BoardMembersController extends Controller
{
    /**
     * List all board members
     */
    public function actionIndex()
    {
        $members = BoardMembers::find()->all();
        return $this->render('index', ['members' => $members]);
    }

    /**
     * Add a new board member
     */
    public function actionAdd()
{
    $model = new BoardMembers();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        // Assign role to the user
        if ($model->role) {
            Yii::$app->authManager->revokeAll($model->user_id); // Remove old roles
            $role = Yii::$app->authManager->getRole($model->role);
            if ($role) {
                Yii::$app->authManager->assign($role, $model->user_id);
            }
        }
        return $this->redirect(['index']);
    }

    $boards = Boards::find()->select(['name', 'id'])->indexBy('id')->column();
    $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
    $roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();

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
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update role
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }
            return $this->redirect(['index']);
        }
    
        $boards = Boards::find()->select(['name', 'id'])->indexBy('id')->column();
        $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        $roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();
    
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
