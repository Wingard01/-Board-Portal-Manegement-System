<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

/**
 * Console command to create superadmin role and assign all permissions
 */
class AssignRolesController extends Controller
{
    /**
     * Run this command: php yii assign-roles
     */
    public function actionIndex()
    {
        $auth = Yii::$app->authManager;

        // --- Superadmin setup ---
        $superadminUserId = 102; // CHANGE to your superadmin user ID

        // Check if superadmin role exists
        $superadmin = $auth->getRole('superadmin');
        if (!$superadmin) {
            $superadmin = $auth->createRole('superadmin');
            $superadmin->description = 'Super Administrator with all rights';
            $auth->add($superadmin);
            echo "Superadmin role created.\n";
        } else {
            echo "Superadmin role already exists.\n";
        }

        // Assign all existing permissions to superadmin
        $permissions = $auth->getPermissions();
        foreach ($permissions as $perm) {
            if (!$auth->hasChild($superadmin, $perm)) {
                $auth->addChild($superadmin, $perm);
                echo "Assigned permission '{$perm->name}' to superadmin.\n";
            }
        }
        echo "All permissions assigned to superadmin.\n";

        // Assign superadmin role to the user
        if (!$auth->getAssignment('superadmin', $superadminUserId)) {
            $auth->assign($superadmin, $superadminUserId);
            echo "Superadmin role assigned to user ID: $superadminUserId\n";
        } else {
            echo "User already has superadmin role.\n";
        }

        // Clear RBAC cache to ensure changes take effect immediately
        $auth->invalidateCache();
        echo "RBAC cache cleared.\n";
    }
}
