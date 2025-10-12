<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

class AssignRolesController extends Controller
{
    /**
     * Assign roles to users.
     *
     * Usage:
     * php yii assign-roles/index
     */
    public function actionIndex()
    {
        $auth = Yii::$app->authManager;

        // Example: assign Group Admin (ga) to user with ID 1
        $userId = 1;
        $roleName = 'ga';
        if (!$auth->getAssignment($roleName, $userId)) {
            $role = $auth->getRole($roleName);
            $auth->assign($role, $userId);
            echo "Assigned role '$roleName' to user $userId\n";
        } else {
            echo "User $userId already has role '$roleName'\n";
        }

        // Example: assign Company Admin (ca) to user with ID 2
        $userId2 = 2;
        $roleName2 = 'ca';
        if (!$auth->getAssignment($roleName2, $userId2)) {
            $role2 = $auth->getRole($roleName2);
            $auth->assign($role2, $userId2);
            echo "Assigned role '$roleName2' to user $userId2\n";
        } else {
            echo "User $userId2 already has role '$roleName2'\n";
        }
    }
}
