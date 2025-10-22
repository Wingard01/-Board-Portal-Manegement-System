<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

/**
 * Console command to seed BoardPortal RBAC roles and permissions
 */
class AssignRolesController extends Controller
{
    /**
     * Run this command: php yii assign-roles/init
     */
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // --- Clear old RBAC data ---
        $auth->removeAll();
        echo "Cleared old RBAC data.\n";

        // ===== PERMISSIONS =====
        $permissions = [
            // Company
            'company.view', 'company.create', 'company.update', 'company.delete',
            // Board
            'board.view', 'board.create', 'board.update', 'board.delete',
            'board-member.view', 'board-member.create', 'board-member.update',
            // Committee
            'committee.view', 'committee.create', 'committee.update', 'committee.assign',
            'committee.dashboard.view', // enhanced: committee-specific dashboard
            // Meeting
            'meeting.view', 'meeting.create', 'meeting.update', 'meeting.rsvp', 'meeting.notify',
            'meeting.guest.view', // guest/observer access
            // Documents
            'documents.view', 'documents.create', 'documents.delete', 'documents.download',
            'documents.versioning', 'documents.tagging', 'documents.audit',
            // Actions/Resolutions
            'action.view', 'action.create', 'action.update', 'action.delete', 'action.reminder',
            // Reports
            'reports.view', 'reports.generate', 'reports.filter', 'reports.graphical',
            // Calendar / Notifications
            'calendar.view', 'calendar.sync', 'notifications.send',
            // Users & Roles
            'user.view', 'user.create', 'user.update', 'user.delete',
            'role.manage', 'permission.manage',
        ];

        foreach ($permissions as $permName) {
            $perm = $auth->createPermission($permName);
            $perm->description = ucfirst(str_replace('.', ' ', $permName));
            $auth->add($perm);
            echo "Permission '{$permName}' created.\n";
        }

        // ===== ROLES =====
        $roles = [
            'superadmin' => [], // gets all permissions dynamically
            'CompanyAdmin' => [
                'company.view', 'company.create', 'company.update',
                'board.view', 'board.create', 'board.update',
                'board-member.view', 'board-member.create',
                'committee.view', 'committee.create', 'committee.update', 'committee.assign',
                'meeting.view', 'meeting.create', 'meeting.update', 'meeting.rsvp', 'meeting.notify',
                'documents.view', 'documents.create', 'documents.versioning', 'documents.tagging',
                'reports.view', 'reports.generate', 'reports.filter', 'reports.graphical',
                'user.view', 'role.manage',
            ],
            'Secretary' => [
                'meeting.view', 'meeting.create', 'meeting.update', 'meeting.rsvp', 'meeting.notify',
                'documents.view', 'documents.create', 'documents.versioning', 'documents.tagging',
                'action.view', 'action.create', 'action.update', 'action.reminder',
                'reports.view', 'reports.generate', 'reports.filter', 'reports.graphical',
                'calendar.view', 'notifications.send',
            ],
            'BoardMember' => [
                'board.view', 'committee.view', 'committee.dashboard.view',
                'meeting.view', 'documents.view', 'action.view',
                'reports.view', 'reports.filter', 'calendar.view',
            ],
            'Guest' => [
                'meeting.guest.view',
                'documents.view',
            ],
        ];

        // Create roles
        foreach ($roles as $roleName => $rolePerms) {
            $role = $auth->createRole($roleName);
            $auth->add($role);
            echo "Role '{$roleName}' created.\n";

            // Assign specific permissions for roles (except Superadmin)
            if ($roleName !== 'superadmin') {
                foreach ($rolePerms as $permName) {
                    $perm = $auth->getPermission($permName);
                    if ($perm) {
                        $auth->addChild($role, $perm);
                        echo "Assigned permission '{$permName}' to role '{$roleName}'.\n";
                    }
                }
            }
        }

        // --- Assign all permissions to Superadmin dynamically ---
        $superadmin = $auth->getRole('superadmin');
        foreach ($auth->getPermissions() as $perm) {
            if (!$auth->hasChild($superadmin, $perm)) {
                $auth->addChild($superadmin, $perm);
                echo "Assigned permission '{$perm->name}' to superadmin.\n";
            }
        }

        // --- Assign Superadmin role to a user ---
        $superadminUserId = 102; // Change this to your actual Superadmin user ID
        $auth->assign($superadmin, $superadminUserId);
        echo "superadmin role assigned to user ID {$superadminUserId}.\n";

        echo "RBAC roles and permissions seeded successfully.\n";
    }
}
