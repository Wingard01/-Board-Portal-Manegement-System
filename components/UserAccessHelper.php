<?php

namespace app\components;

use app\models\Company;
use app\models\CompanyMember;
use app\models\Users;
use Yii;

class UserAccessHelper
{
    /**
     * Returns dashboards the user can access.
     * Only two types now:
     *  - Superadmin dashboard
     *  - Company dashboards
     */
    public static function getAccessibleDashboards($userId)
    {
        $dashboards = [];

        $user = Users::findOne($userId);
        if (!$user) {
            return $dashboards;
        }

        // =======================================================
        //  SUPERADMIN
        // =======================================================
        if (Yii::$app->user->can('superadmin')) {
            $dashboards[] = [
                'label' => 'Superadmin Dashboard',
                'dashboard' => ['/site/dashboard'],
                'type' => 'superadmin',
            ];
            return $dashboards;
        }

        // =======================================================
        //  NORMAL USER → COMPANY ACCESS
        // =======================================================
        $companyIds = [];

        // 1️⃣ From membership table
        $memberships = CompanyMember::find()
            ->where(['user_id' => $userId])
            ->all();

        foreach ($memberships as $m) {
            if (!in_array($m->company_id, $companyIds)) {
                $companyIds[] = $m->company_id;
            }
        }

        // 2️⃣ Direct company assignment
        if ($user->company_id && !in_array($user->company_id, $companyIds)) {
            $companyIds[] = $user->company_id;
        }

        // Build dashboards
        foreach ($companyIds as $id) {
            $company = Company::findOne($id);
            if ($company) {
                $dashboards[] = [
                    'label' => $company->name,
                    'dashboard' => ['/company/dashboard', 'id' => $company->id],
                    'type' => 'company',
                ];
            }
        }

        return $dashboards;
    }

    /**
     * Returns the label of the currently active company or superadmin info.
     */
    public static function getCurrentEntityLabel($user)
    {
        if (!$user || $user->isGuest) {
            return null;
        }

        $userModel = Users::findOne($user->id);

        // ============================================
        // Company-level user
        // ============================================
        if ($userModel && $userModel->company_id) {
            $company = Company::findOne($userModel->company_id);
            if ($company) {
                return [
                    'name' => $company->name,
                    'label' => 'Active Company',
                ];
            }
        }

        // ============================================
        // Superadmin fallback
        // ============================================
        if (Yii::$app->user->can('superadmin')) {
            return [
                'name' => 'Super Administrator',
                'label' => 'Full System Access',
            ];
        }

        return null;
    }
}
