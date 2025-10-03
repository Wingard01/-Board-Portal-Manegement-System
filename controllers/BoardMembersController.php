<?php

namespace app\controllers;

use Yii;
use app\models\BoardMembers;
use app\models\Boards;
use app\models\Users;
use app\models\Roles;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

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
            return $this->redirect(['index']);
        }

        $boards = Boards::find()->select(['name', 'id'])->indexBy('id')->column();
        $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        $roles = Roles::find()->select(['name', 'id'])->indexBy('id')->column();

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
            return $this->redirect(['index']);
        }

        $boards = Boards::find()->select(['name', 'id'])->indexBy('id')->column();
        $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        $roles = Roles::find()->select(['name', 'id'])->indexBy('id')->column();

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
