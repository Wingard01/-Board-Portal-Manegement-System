<?php
namespace app\components;

use app\models\Boards;
use app\models\BoardMembers;
use app\models\Company;
use app\models\CompanyMember;
use app\models\Group;
use app\models\Users;
use Yii;

class UserAccessHelper
{
    public static function getAccessibleDashboards($userId)
    {
        $dashboards = [];

        // --- Fetch the user ---
        $user = Users::findOne($userId);
        if (!$user) {
            return $dashboards;
        }

        // ============================================
        // 🧑‍💼 SUPERADMIN DASHBOARD
        // ============================================
        if (Yii::$app->user->can('superadmin')) {
            $dashboards[] = [
                'label' => 'Superadmin Dashboard',
                'dashboard' => ['/site/dashboard'],
                'type' => 'superadmin',
            ];
            // Optional: return immediately if superadmin shouldn’t see others
            return $dashboards;
        }


        // ============================================
        // 1️⃣ GROUP DASHBOARDS (via board memberships)
        // ============================================
        $groupBoards = Boards::find()
            ->joinWith('boardMembers bm')
            ->where(['bm.user_id' => $userId])
            ->andWhere(['not', ['boards.group_id' => null]])
            ->all();

        foreach ($groupBoards as $board) {
            $group = Group::findOne($board->group_id);
            if ($group) {
                $dashboards[] = [
                    'label' => 'Group: ' . $group->name,
                    'dashboard' => ['/group/dashboard', 'group_id' => $group->id],
                    'type' => 'group',
                ];
            }
        }

        // ====================================================
        // 2️⃣ COMPANY DASHBOARDS (via board memberships)
        // ====================================================
        $companyBoards = Boards::find()
            ->joinWith('boardMembers bm')
            ->where(['bm.user_id' => $userId])
            ->andWhere(['not', ['boards.company_id' => null]])
            ->all();

        foreach ($companyBoards as $board) {
            $company = Company::findOne($board->company_id);
            if ($company) {
                $dashboards[] = [
                    'label' => 'Company Board: ' . $company->name,
                    'dashboard' => ['/company/dashboard', 'id' => $company->id],
                    'type' => 'company',
                ];
            }
        }

        // ====================================================
        // 3️⃣ COMPANY DASHBOARDS (via company membership)
        // ====================================================
        $companyMemberships = CompanyMember::find()
            ->where(['user_id' => $userId])
            ->all();

        foreach ($companyMemberships as $membership) {
            $company = Company::findOne($membership->company_id);
            if ($company) {
                if ($company->parent_id) {
                    // It's a branch → own branch-level dashboard
                    $dashboards[] = [
                        'label' => 'Branch: ' . $company->name,
                        'dashboard' => ['/branch/dashboard', 'id' => $company->id],
                        'type' => 'branch',
                    ];
                } else {
                    // It's a standalone or parent company
                    $dashboards[] = [
                        'label' => 'Company: ' . $company->name,
                        'dashboard' => ['/company/dashboard', 'id' => $company->id],
                        'type' => 'company',
                    ];
                }
            }
        }

        // ====================================================
        // 4️⃣ USER BELONGS TO GROUP/COMPANY VIA USERS TABLE
        // ====================================================
        // (Handles direct group_id or company_id on user record)

        if ($user->group_id) {
            $group = Group::findOne($user->group_id);
            if ($group) {
                $dashboards[] = [
                    'label' => 'Group Member: ' . $group->name,
                    'dashboard' => ['/group/dashboard', 'group_id' => $group->id],
                    'type' => 'group',
                ];
            }
        }

        if ($user->company_id) {
            $company = Company::findOne($user->company_id);
            if ($company) {
                if ($company->parent_id) {
                    // Branch dashboard
                    $dashboards[] = [
                        'label' => 'Branch Member: ' . $company->name,
                        'dashboard' => ['/branch/dashboard', 'id' => $company->id],
                        'type' => 'branch',
                    ];
                } else {
                    // Company dashboard
                    $dashboards[] = [
                        'label' => 'Company Member: ' . $company->name,
                        'dashboard' => ['/company/dashboard', 'id' => $company->id],
                        'type' => 'company',
                    ];
                }
            }
        }

        return $dashboards;
    }



//for gettimg active branch/company/group

public static function getCurrentEntityLabel($user)
{
    if (!$user || $user->isGuest) {
        return null;
    }

    $userModel = \app\models\Users::findOne($user->id);

    // Check Group first
    if ($userModel && $userModel->group_id) {
        return [
            'name' => $userModel->group->name,
            'label' => 'Active Group',
        ];
    }

    // Then check Company / Branch
    if ($userModel && $userModel->company_id) {
        $company = \app\models\Company::findOne($userModel->company_id);
        if ($company) {
            if ($company->parent_id) {
                return [
                    'name' => $company->name,
                    'label' => 'Active Branch',
                ];
            } else {
                return [
                    'name' => $company->name,
                    'label' => 'Active Company',
                ];
            }
        }
    }

    // Fallback for superadmins
    if (Yii::$app->user->can('superadmin')) {
        return [
            'name' => 'Super Administrator',
            'label' => 'Full System Access',
        ];
    }

    return null;
}



}
