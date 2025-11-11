<?php
namespace app\components;

use app\models\Boards;
use app\models\BoardMembers;
use app\models\Company;
use app\models\CompanyMembers;
use app\models\Group;

class UserAccessHelper
{
    public static function getAccessibleDashboards($userId)
    {
        $dashboards = [];

        // --- GROUP DASHBOARDS (via board memberships) ---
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
                ];
            }
        }

        // --- COMPANY DASHBOARDS (via board memberships) ---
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
                ];
            }
        }

        // --- COMPANY DASHBOARDS (via company membership) ---
        $companyMemberships = CompanyMembers::find()
            ->where(['user_id' => $userId])
            ->all();

        foreach ($companyMemberships as $membership) {
            $company = Company::findOne($membership->company_id);
            if ($company) {
                $dashboards[] = [
                    'label' => 'Company Member: ' . $company->name,
                    'dashboard' => ['/company/dashboard', 'id' => $company->id],
                ];
            }
        }

        return $dashboards;
    }
}
