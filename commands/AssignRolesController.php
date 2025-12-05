<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

/**
 * Console command to seed BoardPortal RBAC roles and permissions
 * Run with: php yii assign-roles/init
 */
class AssignRolesController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        echo "🔄 Old RBAC data cleared.\n\n";

        // ==========================================================
        // PERMISSIONS (Grouped by domain)
        // ==========================================================
        $permissions = [

            // === Company Management ===
            'company.view', 'company.create', 'company.update', 'company.delete', 'company.assign',

            // === Department Management ===
            'department.view', 'department.create', 'department.update', 'department.delete',
            'department.assign', 'department.transfer',

            // === Board Management ===
            'board.view', 'board.create', 'board.update', 'board.delete',
            'board.assign', 'board.publish', 'board.archive',

            // === Board Members ===
            'board-member.view', 'board-member.create', 'board-member.update', 'board-member.delete',
            'board-member.assign', 'board-member.revoke',

            // === Committee Management ===
            'committee.view', 'committee.create', 'committee.update', 'committee.delete',
            'committee.assign', 'committee.reassign', 'committee.archive',
            'committee.dashboard.view',

            // === Meetings ===
            'meeting.view', 'meeting.create', 'meeting.update', 'meeting.delete',
            'meeting.schedule', 'meeting.cancel', 'meeting.postpone',
            'meeting.notify', 'meeting.remind', 'meeting.minutes.upload',
            'meeting.rsvp', 'meeting.signin', 'meeting.guest.view',

            // === Documents ===
            'documents.view', 'documents.create', 'documents.update', 'documents.delete',
            'documents.download', 'documents.share', 'documents.approve',
            'documents.reject', 'documents.versioning', 'documents.tagging', 'documents.audit',

            // === Actions / Resolutions ===
            'action.view', 'action.create', 'action.update', 'action.delete',
            'action.reminder', 'action.assign', 'action.complete', 'action.comment',

            // === Reports ===
            'reports.view', 'reports.generate', 'reports.filter', 'reports.graphical',
            'reports.export.pdf', 'reports.export.excel',

            // === Calendar & Notifications ===
            'calendar.view', 'calendar.sync', 'calendar.manage', 'notifications.send',
            'notifications.view', 'notifications.clear', 'notifications.settings',

            // === User Management ===
            'user.view', 'user.create', 'user.update', 'user.delete', 'user.deactivate',
            'user.assign-role', 'user.reset-password', 'user.import', 'user.export',

            // === Role & Permission Management ===
            'role.view', 'role.create', 'role.update', 'role.delete',
            'permission.manage', 'role.assign', 'role.audit',

            // === Group Management ===
            'group.view', 'group.create', 'group.update', 'group.delete',
            'group.assign', 'group.reassign',

            // === Audit Logs & Settings ===
            'audit.view', 'audit.export', 'audit.clear',
            'settings.view', 'settings.update', 'settings.security', 'settings.system',

            // === Miscellaneous ===
            'help.view', 'support.contact', 'dashboard.view', 'dashboard.admin',
        ];

        // Create permissions
        foreach ($permissions as $permName) {
            $perm = $auth->createPermission($permName);
            $perm->description = ucfirst(str_replace('.', ' ', $permName));
            $auth->add($perm);
        }
        echo "✅ " . count($permissions) . " permissions created.\n\n";


        // ==========================================================
        // ROLES
        // ==========================================================
        $roles = [

            // === SYSTEM LEVEL ===
            'superadmin' => [], // will inherit all permissions

            // === COMPANY LEVEL ===
            'CompanyAdmin' => [
                // Company
                'company.view', 'company.update', 'company.assign',
                // Departments
                'department.view', 'department.create', 'department.update', 'department.assign',
                // Boards
                'board.view', 'board.create', 'board.update', 'board.archive',
                // Committees
                'committee.view', 'committee.create', 'committee.update', 'committee.assign',
                // Meetings
                'meeting.view', 'meeting.create', 'meeting.update', 'meeting.schedule', 'meeting.notify',
                // Documents
                'documents.view', 'documents.create', 'documents.update', 'documents.delete', 'documents.versioning',
                // Users & Roles
                'user.view', 'user.create', 'user.update', 'role.view', 'role.assign',
                // Reports & Audit
                'reports.view', 'reports.generate', 'reports.export.pdf', 'audit.view',
                // Calendar
                'calendar.view', 'calendar.manage', 'notifications.send',
                // Groups
                'group.view', 'group.create', 'group.update',
            ],

            // === DEPARTMENT LEVEL ===
            'DepartmentHead' => [
                'department.view', 'department.update',
                'meeting.view', 'meeting.create', 'meeting.update', 'meeting.notify',
                'documents.view', 'documents.create', 'documents.update',
                'action.view', 'action.create', 'action.update',
                'reports.view', 'reports.generate',
            ],

            // === BOARD LEVEL ===
            'BoardChair' => [
                'board.view', 'board.update', 'board.publish',
                'meeting.view', 'meeting.create', 'meeting.update',
                'documents.view', 'documents.create', 'documents.approve', 'documents.reject',
                'reports.view', 'reports.generate',
            ],

            // === SECRETARY LEVEL ===
            'Secretary' => [
                'meeting.view', 'meeting.create', 'meeting.update', 'meeting.notify',
                'meeting.minutes.upload',
                'documents.view', 'documents.create', 'documents.update', 'documents.versioning',
                'action.view', 'action.create', 'action.update', 'action.reminder',
                'reports.view', 'reports.generate', 'reports.export.pdf',
            ],

            // === BOARD MEMBER LEVEL ===
            'BoardMember' => [
                'board.view', 'committee.view', 'committee.dashboard.view',
                'meeting.view', 'documents.view', 'action.view',
                'reports.view', 'calendar.view',
            ],

            // === GUEST LEVEL ===
            'Guest' => [
                'meeting.guest.view', 'documents.view', 'calendar.view',
            ],
        ];

        // Add roles and permissions
        foreach ($roles as $roleName => $rolePerms) {
            $role = $auth->createRole($roleName);
            $auth->add($role);
            echo "🔹 Role '{$roleName}' created.\n";

            // Attach permissions
            if ($roleName !== 'superadmin') {
                foreach ($rolePerms as $permName) {
                    $perm = $auth->getPermission($permName);
                    if ($perm) {
                        $auth->addChild($role, $perm);
                    }
                }
            }
        }

        // Give Superadmin all permissions
        $superadmin = $auth->getRole('superadmin');
        foreach ($auth->getPermissions() as $perm) {
            if (!$auth->hasChild($superadmin, $perm)) {
                $auth->addChild($superadmin, $perm);
            }
        }

        echo "👑 Superadmin given all permissions.\n";

        // Assign Superadmin to user (adjust user ID)
        $superadminUserId = 102;
        $auth->assign($superadmin, $superadminUserId);
        echo "Superadmin assigned to user ID {$superadminUserId}.\n\n";

        echo "RBAC setup completed successfully.\n";
    }
    public function actionAssignGroupRoles()
{
    $auth = Yii::$app->authManager;

    // Create or get GroupAdmin role
    $groupAdmin = $auth->getRole('GroupAdmin');
    if (!$groupAdmin) {
        $groupAdmin = $auth->createRole('GroupAdmin');
        $auth->add($groupAdmin);
    }

    // Create or get GroupMember role
    $groupMember = $auth->getRole('GroupMember');
    if (!$groupMember) {
        $groupMember = $auth->createRole('GroupMember');
        $auth->add($groupMember);
    }

    // Permissions to assign to GroupAdmin
    $groupAdminPermPrefixes = [
        'group.',            // group management
        'group-member.',     // group members
        'board.',            // boards
        'board-member.',     // board members
        'committee.',        // committees
        'meeting.',          // meetings
        'documents.',        // documents
        'action.',           // actions/resolutions
        'reports.',          // reports
        'user.',             // user management
        'role.',             // role management
        'notifications.',    // notifications
        'calendar.'          // calendar
    ];

    foreach ($auth->getPermissions() as $permission) {
        foreach ($groupAdminPermPrefixes as $prefix) {
            if (str_starts_with($permission->name, $prefix)) {
                if (!$auth->hasChild($groupAdmin, $permission)) {
                    $auth->addChild($groupAdmin, $permission);
                }
                break; // no need to check other prefixes
            }
        }
    }

    // Assign limited view-only permissions to GroupMember
    $viewOnly = [
        'group.view',
        'group-member.view',
        'board.view',
        'board-member.view',
        'committee.view',
        'meeting.view',
        'documents.view',
        'action.view',
        'reports.view',
        'user.view',
        'calendar.view',
        'notifications.view'
    ];

    foreach ($viewOnly as $permName) {
        $perm = $auth->getPermission($permName);
        if ($perm && !$auth->hasChild($groupMember, $perm)) {
            $auth->addChild($groupMember, $perm);
        }
    }

    echo "✅ GroupAdmin and GroupMember roles created with permissions assigned.\n";
}

}
