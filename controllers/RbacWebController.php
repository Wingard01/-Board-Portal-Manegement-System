<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\AuthItem;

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


   /**
     * Show all roles and permissions
     */
    public function actionIndex()
    {
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();
        $permissions = $auth->getPermissions();

        return $this->render('index', [
            'roles' => $roles,
            'permissions' => $permissions,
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
     
         // 🔒 Restricted permissions (only Super Admin can assign)
         $restrictedPermissions = [
             'company.add',
            //  'assignSuperRoles',
             'company.delete',
            //  'superadmin',
         ];
     
         $allPermissions = $auth->getPermissions();
         $assigned = $auth->getPermissionsByRole($role);
     
         // Get current user
         $currentUserId = Yii::$app->user->id;
         $currentUserRoles = $auth->getRolesByUser($currentUserId);
         $isSuperAdmin = isset($currentUserRoles['superadmin']);
     
         // Hide restricted permissions in the UI for non-super admins
         if (!$isSuperAdmin) {
             foreach ($restrictedPermissions as $restricted) {
                 unset($allPermissions[$restricted]);
             }
         }
     
         if (Yii::$app->request->isPost) {
             $selectedPerms = Yii::$app->request->post('permissions', []);
     
             // Remove old ones
             $auth->removeChildren($roleObj);
     
             foreach ($selectedPerms as $permName) {
                 // 🚫 Prevent assigning restricted permissions unless user is superAdmin
                 if (in_array($permName, $restrictedPermissions) && !$isSuperAdmin) {
                     Yii::$app->session->setFlash('error', "You are not allowed to assign the '{$permName}' permission.");
                     return $this->redirect(['index']);
                 }
     
                 $perm = $auth->getPermission($permName);
                 if ($perm) {
                     $auth->addChild($roleObj, $perm);
                 }
             }
     
             Yii::$app->session->setFlash('success', 'Permissions updated successfully!');
             return $this->redirect(['roles/index']);
         }
     
         return $this->render('assign-permissions', [
             'role' => $roleObj,
             'allPermissions' => $allPermissions,
             'assigned' => array_keys($assigned),
         ]);
     }
     

    /**
     * Create a new permission
     */
    

    public function actionCreatePermission()
    {
        $model = new AuthItem();
        $model->type = 2; // set type to permission
    
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
    
            $auth = Yii::$app->authManager;
            if ($auth->getPermission($model->name)) {
                Yii::$app->session->setFlash('error', 'Permission already exists.');
            } else {
                // Use authManager to keep RBAC cache consistent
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
    
        // Wrap the RBAC permission in a dummy AR-like model so ActiveForm works
        $model = new \app\models\AuthItem();
        $model->name = $perm->name;
        $model->description = $perm->description;
    
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $newName = $model->name;
            $description = $model->description;
    
            $perm->name = $newName;
            $perm->description = $description;
            $auth->update($name, $perm);
    
            Yii::$app->session->setFlash('success', 'Permission updated successfully!');
            return $this->redirect(['index']);
        }
    
        return $this->render('update-permission', [
            'model' => $model,  // <-- now view has $model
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