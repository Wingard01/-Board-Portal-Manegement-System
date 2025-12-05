<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use app\models\AuthItem;
use app\models\ItemSearch;
use app\models\Users;

class RoleController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view'],
                        'allow' => true,
                        'roles' => ['@'], // Authenticated users
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('role.view');
                        },
                    ],
                    [
                        'actions' => ['create', 'update', 'create-permission', 'update-permission'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('role.create');
                        },
                    ],
                    [
                        'actions' => ['delete', 'delete-permission'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('role.delete');
                        },
                    ],
                    [
                        'actions' => ['perms', 'assign', 'assign-users', 'assign-users-action', 'user-search'],
                        'allow' => true,
                        'roles' => ['@'],
                        // 'matchCallback' => function ($rule, $action) {
                        //     return Yii::$app->user->can('permissions.assign');
                        // },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'delete-permission' => ['POST'],
                    'assign' => ['POST'],
                    'assign-users-action' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new ItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        if ($model->type !== 1) {
            throw new NotFoundHttpException('Only roles can be viewed.');
        }
        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new AuthItem();
        $model->type = 1; // Role

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $auth = Yii::$app->authManager;
            if ($auth->getRole($model->name)) {
                $model->addError('name', "Role name '{$model->name}' already exists.");
            } else {
                $role = $auth->createRole($model->name);
                $role->description = $model->description;
                $auth->add($role);
                Yii::$app->session->setFlash('success', 'Role created successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($id);
        if (!$role) {
            throw new NotFoundHttpException('Role not found.');
        }

        $model = new AuthItem();
        $model->name = $role->name;
        $model->description = $role->description;
        $model->type = 1;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $newName = trim($model->name);
            $newDescription = trim($model->description);

            if ($newName !== $id) {
                if ($auth->getRole($newName)) {
                    $model->addError('name', "Role name '$newName' already exists.");
                    return $this->render('update', ['model' => $model]);
                }
                $auth->remove($role);
                $newRole = $auth->createRole($newName);
                $newRole->description = $newDescription;
                $auth->add($newRole);
                Yii::$app->db->createCommand("UPDATE auth_assignment SET item_name = :newName WHERE item_name = :oldName")
                    ->bindValues([':newName' => $newName, ':oldName' => $id])
                    ->execute();
                Yii::$app->db->createCommand("UPDATE auth_item_child SET parent = :newName WHERE parent = :oldName")
                    ->bindValues([':newName' => $newName, ':oldName' => $id])
                    ->execute();
                Yii::$app->session->setFlash('success', 'Role renamed and updated successfully.');
            } else {
                $role->description = $newDescription;
                $auth->update($id, $role);
                Yii::$app->session->setFlash('success', 'Role updated successfully.');
            }
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($id);
        if (!$role) {
            throw new NotFoundHttpException('Role not found.');
        }
        if ($id === 'super_admin') {
            Yii::$app->session->setFlash('error', 'Cannot delete the super_admin role.');
            return $this->redirect(['index']);
        }
        if ($auth->getAssignments($id)) {
            Yii::$app->session->setFlash('error', 'Cannot delete role with active user assignments.');
            return $this->redirect(['index']);
        }
        $auth->remove($role);
        Yii::$app->session->setFlash('success', 'Role deleted successfully.');
        return $this->redirect(['index']);
    }

    public function actionCreatePermission()
    {
        $model = new AuthItem();
        $model->type = 2; // Permission

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $auth = Yii::$app->authManager;
            if ($auth->getPermission($model->name)) {
                $model->addError('name', "Permission name '{$model->name}' already exists.");
            } else {
                $perm = $auth->createPermission($model->name);
                $perm->description = $model->description;
                $auth->add($perm);
                Yii::$app->session->setFlash('success', 'Permission created successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create-permission', ['model' => $model]);
    }

    public function actionUpdatePermission($id)
    {
        $auth = Yii::$app->authManager;
        $perm = $auth->getPermission($id);
        if (!$perm) {
            throw new NotFoundHttpException('Permission not found.');
        }

        $model = new AuthItem();
        $model->name = $perm->name;
        $model->description = $perm->description;
        $model->type = 2;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $newName = trim($model->name);
            $newDescription = trim($model->description);

            if ($newName !== $id) {
                if ($auth->getPermission($newName)) {
                    $model->addError('name', "Permission name '$newName' already exists.");
                    return $this->render('update-permission', ['model' => $model]);
                }
                $auth->remove($perm);
                $newPerm = $auth->createPermission($newName);
                $newPerm->description = $newDescription;
                $auth->add($newPerm);
                Yii::$app->db->createCommand("UPDATE auth_item_child SET child = :newName WHERE child = :oldName")
                    ->bindValues([':newName' => $newName, ':oldName' => $id])
                    ->execute();
                Yii::$app->session->setFlash('success', 'Permission renamed and updated successfully.');
            } else {
                $perm->description = $newDescription;
                $auth->update($id, $perm);
                Yii::$app->session->setFlash('success', 'Permission updated successfully.');
            }
            return $this->redirect(['index']);
        }

        return $this->render('update-permission', ['model' => $model]);
    }

    public function actionDeletePermission($id)
    {
        $auth = Yii::$app->authManager;
        $perm = $auth->getPermission($id);
        if (!$perm) {
            throw new NotFoundHttpException('Permission not found.');
        }
        $auth->remove($perm);
        Yii::$app->session->setFlash('success', 'Permission deleted successfully.');
        return $this->redirect(['index']);
    }

    public function actionPerms($name)
    {
        $model = AuthItem::findOne(['name' => $name, 'type' => 1]);
        if (!$model) {
            throw new NotFoundHttpException('Role not found.');
        }

        $auth = Yii::$app->authManager;
        $available = [];
        $assigned = [];
        $permissions = AuthItem::find()->where(['type' => 2])->all();

        foreach ($model->authItemChildren as $perm) {
            $assigned[$perm->child] = $perm->child0->description;
        }
        foreach ($permissions as $perm) {
            if (!isset($assigned[$perm->name])) {
                $available[$perm->name] = $perm->description;
            }
        }

        return $this->render('perms', [
            'model' => $model,
            'available' => $available,
            'assigned' => $assigned,
            'name' => $name,
        ]);
    }

    public function actionAssign($name, $action)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($name);
        if (!$role) {
            throw new NotFoundHttpException('Role not found.');
        }

        $post = Yii::$app->request->post();
        $perms = $post['selected'] ?? [];
        $errors = [];

        if ($action === 'assign') {
            foreach ($perms as $permName) {
                try {
                    $perm = $auth->getPermission($permName);
                    if ($perm && !$auth->hasChild($role, $perm)) {
                        $auth->addChild($role, $perm);
                    }
                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
        } elseif ($action === 'delete') {
            foreach ($perms as $permName) {
                try {
                    $perm = $auth->getPermission($permName);
                    if ($perm) {
                        $auth->removeChild($role, $perm);
                    }
                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            $this->actionPermSearch($name, 'available', ''),
            $this->actionPermSearch($name, 'assigned', ''),
            $errors,
        ];
    }

    public function actionPermSearch($name, $target, $term = '')
    {
        $model = AuthItem::findOne(['name' => $name, 'type' => 1]);
        if (!$model) {
            throw new NotFoundHttpException('Role not found.');
        }

        $auth = Yii::$app->authManager;
        $permissions = AuthItem::find()->where(['type' => 2])->all();
        $available = [];
        $assigned = [];

        foreach ($model->authItemChildren as $perm) {
            $assigned[$perm->child] = $perm->child0->description;
        }
        foreach ($permissions as $perm) {
            if (!isset($assigned[$perm->name])) {
                $available[$perm->name] = $perm->description;
            }
        }

        $result = [];
        $var = $target === 'available' ? $available : $assigned;
        if (!empty($term)) {
            foreach ($var as $name => $descr) {
                if (stripos($descr, $term) !== false || stripos($name, $term) !== false) {
                    $result[$name] = $descr;
                }
            }
        } else {
            $result = $var;
        }

        return Html::renderSelectOptions('', $result);
    }

    public function actionAssignUsers($name)
    {
        $model = AuthItem::findOne(['name' => $name, 'type' => 1]);
        if (!$model) {
            throw new NotFoundHttpException('Role not found.');
        }

        $auth = Yii::$app->authManager;
        $available = [];
        $assigned = [];
        $users = Users::find()->all();

        foreach ($auth->getAssignments($name) as $assignment) {
            $user = Users::findOne($assignment->userId);
            if ($user) {
                $assigned[$user->id] = $user->username;
            }
        }
        foreach ($users as $user) {
            if (!isset($assigned[$user->id])) {
                $available[$user->id] = $user->username;
            }
        }

        return $this->render('assign-users', [
            'model' => $model,
            'available' => $available,
            'assigned' => $assigned,
            'name' => $name,
        ]);
    }

    public function actionUserSearch($name, $target, $term = '')
    {
        $model = AuthItem::findOne(['name' => $name, 'type' => 1]);
        if (!$model) {
            throw new NotFoundHttpException('Role not found.');
        }

        $auth = Yii::$app->authManager;
        $available = [];
        $assigned = [];
        $users = Users::find()->all();

        foreach ($auth->getAssignments($name) as $assignment) {
            $user = Users::findOne($assignment->userId);
            if ($user) {
                $assigned[$user->id] = $user->username;
            }
        }
        foreach ($users as $user) {
            if (!isset($assigned[$user->id])) {
                $available[$user->id] = $user->username;
            }
        }

        $result = [];
        $var = $target === 'available' ? $available : $assigned;
        if (!empty($term)) {
            foreach ($var as $id => $username) {
                if (stripos($username, $term) !== false || stripos((string)$id, $term) !== false) {
                    $result[$id] = $username;
                }
            }
        } else {
            $result = $var;
        }

        return Html::renderSelectOptions('', $result);
    }

    public function actionAssignUsersAction($name, $action)
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($name);
        if (!$role) {
            throw new NotFoundHttpException('Role not found.');
        }

        $post = Yii::$app->request->post();
        $users = $post['selected'] ?? [];
        $errors = [];

        if ($action === 'assign') {
            foreach ($users as $userId) {
                try {
                    $user = Users::findOne($userId);
                    if ($user && !$auth->getAssignment($name, $userId)) {
                        $auth->assign($role, $userId);
                    }
                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
        } elseif ($action === 'delete') {
            foreach ($users as $userId) {
                try {
                    $auth->revoke($role, $userId);
                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            $this->actionUserSearch($name, 'available', ''),
            $this->actionUserSearch($name, 'assigned', ''),
            $errors,
        ];
    }

    protected function findModel($id)
    {
        if (($model = AuthItem::findOne(['name' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested item does not exist.');
    }
}