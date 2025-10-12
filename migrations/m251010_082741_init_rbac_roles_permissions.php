<?php

use yii\db\Migration;

class m251010_082741_init_rbac_roles_permissions extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // --- Create Roles ---
        $roles = [
            'ga' => 'Group Admin',   // Super admin for the whole group
            'ca' => 'Company Admin', // Admin limited to their company
        ];

        foreach ($roles as $name => $desc) {
            if (!$auth->getRole($name)) {
                $role = $auth->createRole($name);
                $role->description = $desc;
                $auth->add($role);
            }
        }

        // --- Create Permissions ---
        $permissions = [
            'company.create' => 'Create a company',
            'company.view' => 'View company details',
            'company.update' => 'Update company info',
            'company.delete' => 'Delete company',
            'user.manage' => 'Manage users in the system',
        ];

        foreach ($permissions as $name => $desc) {
            if (!$auth->getPermission($name)) {
                $p = $auth->createPermission($name);
                $p->description = $desc;
                $auth->add($p);
            }
        }

        // --- Assign Permissions to Roles ---
        $ga = $auth->getRole('ga');
        $ca = $auth->getRole('ca');

        // Group Admin gets ALL permissions
        foreach (array_keys($permissions) as $pname) {
            $perm = $auth->getPermission($pname);
            if ($perm) {
                $auth->addChild($ga, $perm);
            }
        }

        // Company Admin gets only these permissions
        foreach (['company.view', 'company.update', 'user.manage'] as $pname) {
            $perm = $auth->getPermission($pname);
            if ($perm) {
                $auth->addChild($ca, $perm);
            }
        }
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;

        $permissions = [
            'company.create',
            'company.view',
            'company.update',
            'company.delete',
            'user.manage',
        ];

        foreach ($permissions as $pname) {
            $p = $auth->getPermission($pname);
            if ($p) $auth->remove($p);
        }

        foreach (['ga', 'ca'] as $rname) {
            $r = $auth->getRole($rname);
            if ($r) $auth->remove($r);
        }
    }
}
