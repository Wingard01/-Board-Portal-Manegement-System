<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use app\models\Users;

class RbacWebController extends Controller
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

        $allPermissions = $auth->getPermissions();
        $assigned = $auth->getPermissionsByRole($role);

        if (Yii::$app->request->isPost) {
            $selectedPerms = Yii::$app->request->post('permissions', []);

            // Remove all existing permissions from this role
            $auth->removeChildren($roleObj);

            // Reassign new ones
            foreach ($selectedPerms as $permName) {
                $perm = $auth->getPermission($permName);
                if ($perm) {
                    $auth->addChild($roleObj, $perm);
                }
            }

            Yii::$app->session->setFlash('success', 'Permissions updated successfully!');
            return $this->redirect(['index']);
        }

        return $this->render('assign-permissions', [
            'role' => $roleObj,
            'allPermissions' => $allPermissions,
            'assigned' => array_keys($assigned),
        ]);
    }
}
