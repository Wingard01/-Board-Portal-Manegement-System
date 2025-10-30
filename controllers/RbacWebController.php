<?php
namespace app\controllers;

use Yii;
use yii\data\ArrayDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\base\DynamicModel;


class RbacWebController extends Controller
{
    public function behaviors()
    {
    return [
        'access' => [
            'class' => \yii\filters\AccessControl::class,
            'only' => ['index', 'create-permission', 'update-permission', 'delete-permission', 'assign-permissions'],
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['superadmin','admin'], // only superadmin can access RBAC
                ],
            ],
            'denyCallback' => function () {
                return Yii::$app->response->redirect(['site/dashboard']);
            },
        ],
        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => [
                'delete-permission' => ['POST'],
            ],
        ],
    ];
}

public function actionCheckAdminPermissions($id)
{
    $auth = Yii::$app->authManager;

    $roles = $auth->getRolesByUser($id);
    $perms = $auth->getPermissionsByUser($id);

    echo "<pre>";
    echo "Roles:\n";
    print_r(array_keys($roles));
    echo "\nPermissions:\n";
    print_r(array_keys($perms));
    echo "</pre>";

    exit; // stop further rendering
}

   /**
     * Show all roles and permissions
     */
    public function actionIndex()
{
    $auth = Yii::$app->authManager;

    $roles = $auth->getRoles();
    $permissions = $auth->getPermissions();

    // Wrap in ArrayDataProvider for pagination
    $rolesProvider = new ArrayDataProvider([
        'allModels' => $roles,
        'pagination' => [
            'pageSize' => 5, // adjust as needed
        ],
    ]);

    $permissionsProvider = new ArrayDataProvider([
        'allModels' => $permissions,
        'pagination' => [
            'pageSize' => 10, // adjust as needed
        ],
    ]);

    return $this->render('index', [
        'rolesProvider' => $rolesProvider,
        'permissionsProvider' => $permissionsProvider,
    ]);
}

    /**
     * Assign permissions to a role
     */


public function actionAssignPermissions($role)
{
    $auth = Yii::$app->authManager;
    $roleObj = $auth->getRole($role);

    if (!$roleObj) {
        throw new NotFoundHttpException("Role not found: $role");
    }

    $allPermissions = $auth->getPermissions();
    $assigned = array_keys($auth->getPermissionsByRole($role));

    // Convert to ArrayDataProvider for pagination
    $permissionsProvider = new ArrayDataProvider([
        'allModels' => $allPermissions,
        'pagination' => [
            'pageSize' => 10, // show 10 permissions per page
        ],
    ]);

    if (Yii::$app->request->isPost) {
        $selectedPerms = Yii::$app->request->post('permissions', []);
        $auth->removeChildren($roleObj);

        foreach ($selectedPerms as $permName) {
            $permObj = $auth->getPermission($permName);
            if ($permObj) {
                $auth->addChild($roleObj, $permObj);
            }
        }

        Yii::$app->session->setFlash('success', 'Permissions updated successfully!');
        return $this->redirect(['index']);
    }

    return $this->render('assign-permissions', [
        'role' => $roleObj,
        'permissionsProvider' => $permissionsProvider,
        'assigned' => $assigned,
    ]);
}

     

    /**
     * Create a new permission
     */
    public function actionCreatePermission()
{
    $model = DynamicModel::validateData([
        'name' => '',
        'description' => '',
    ], [
        [['name', 'description'], 'required'],
        ['name', 'string', 'max' => 64],
        ['description', 'string', 'max' => 255],
    ]);

    $auth = Yii::$app->authManager;

    if ($model->load(Yii::$app->request->post()) && $model->validate()) {
        if ($auth->getPermission($model->name)) {
            Yii::$app->session->setFlash('error', 'Permission already exists.');
        } else {
            $perm = $auth->createPermission($model->name);
            $perm->description = $model->description;
            $auth->add($perm);
            Yii::$app->session->setFlash('success', 'Permission created successfully!');
        }

        return $this->redirect(['index']);
    }

    return $this->render('create-permission', [
        'model' => $model,
    ]);
}
    /**
     * Update an existing permission
     */
    
public function actionUpdatePermission($name)
{
    $auth = Yii::$app->authManager;
    $perm = $auth->getPermission($name);

    if (!$perm) {
        throw new NotFoundHttpException("Permission not found: $name");
    }

    // Wrap the permission in a DynamicModel for form reuse
    $model = DynamicModel::validateData([
        'name' => $perm->name,
        'description' => $perm->description,
    ], [
        [['name', 'description'], 'required'],
        ['name', 'string', 'max' => 64],
        ['description', 'string', 'max' => 255],
    ]);

    if ($model->load(Yii::$app->request->post()) && $model->validate()) {
        $perm->name = $model->name;
        $perm->description = $model->description;
        $auth->update($name, $perm);

        Yii::$app->session->setFlash('success', 'Permission updated successfully!');
        return $this->redirect(['index']);
    }

    return $this->render('update-permission', [
        'model' => $model,
    ]);
}


    
    /**
     * Delete a permission
     */
    public function actionDeletePermission($name)
    {
        $auth = Yii::$app->authManager;
        $perm = $auth->getPermission($name);

        if (!$perm) {
            throw new NotFoundHttpException("Permission not found: $name");
        }

        $auth->remove($perm);
        Yii::$app->session->setFlash('success', 'Permission deleted successfully!');
        return $this->redirect(['index']);
    }
}
