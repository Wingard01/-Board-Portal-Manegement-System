<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Roles;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class RolesController extends Controller
{

    public function actionAddRole()
    {
        $model = new Roles();

        // If the form is submitted and valid, save the role
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Role created successfully!');
            return $this->redirect(['roles/add-role']); // redirect after save
        }

        // Otherwise just show the form
        return $this->render('add-role', [

            'model' => $model,
        ]);
    }
     public function actionView()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Roles::find(),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
            ],
        ]);

        return $this->render('view', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Role updated successfully!');
            return $this->redirect(['view']);
        }

        return $this->render('update-role', [
            'model' => $model,
        ]);
    }

    /**
     * Delete a role
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Role deleted successfully!');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete the role.');
        }

        return $this->redirect(['view']);
    }

    /**
     * Finds the Roles model based on its primary key value.
     * @param integer $id
     * @return Roles
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = Roles::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested role does not exist.');
    }
}

