<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\AuthItem;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class RolesController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        // 'roles' => ['@']
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AuthItem::find()->where(['type' => 1]), // type=1 means Role
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new AuthItem();
        $model->type = 1; // Role

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $auth = Yii::$app->authManager;
            $role = $auth->createRole($model->name);
            $role->description = $model->description;
            $auth->add($role);

            Yii::$app->session->setFlash('success', 'Role created successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }


    public function actionUpdate($id)
{
    $auth = Yii::$app->authManager;
    $role = $auth->getRole($id);

    if (!$role) {
        throw new NotFoundHttpException("Role not found.");
    }

    $model = new \app\models\AuthItem();
    $model->name = $role->name;
    $model->description = $role->description;
    $model->type = 1;

    if ($model->load(Yii::$app->request->post())) {
        $newName = trim($model->name);
        $newDescription = trim($model->description);

         // If name changed
         if ($newName !== $id) {
            // Check if new name already exists
            if ($auth->getRole($newName)) {
                // Add a validation error directly to the model (so it shows below the input)
                $model->addError('name', "Role name '$newName' already exists.");
                return $this->render('update', ['model' => $model]);
            }

            // Remove old role
            $auth->remove($role);

            // Create new role with new name
            $newRole = $auth->createRole($newName);
            $newRole->description = $newDescription;
            $auth->add($newRole);

            // Copy assignments (optional)
            $db = Yii::$app->db;
            $db->createCommand("
                UPDATE auth_assignment SET item_name = :newName WHERE item_name = :oldName
            ", [':newName' => $newName, ':oldName' => $id])->execute();

            Yii::$app->session->setFlash('success', 'Role renamed and updated successfully.');
            return $this->redirect(['index']);
        } else {
            // Only update description
            $role->description = $newDescription;
            $auth->update($id, $role);
            Yii::$app->session->setFlash('success', 'Role updated successfully.');
            return $this->redirect(['index']);
        }
    }

    return $this->render('update', ['model' => $model]);
}

    
    
    



    public function actionDelete($id)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($id);
        if ($role) {
            $auth->remove($role);
        }
        return $this->redirect(['index']);
    }
}
