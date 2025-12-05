<?php

namespace app\components;

use Yii;
use app\models\Users;
use app\models\Company;
use app\models\Group;

class UserSidebarHelper
{
    /**
     * Determine the correct sidebar type for the logged-in user.
     * Possible values: 'superadmin', 'group', 'company', 'branch', null
     */
    public static function getSidebarType()
    {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            return null; // Guests don't get a sidebar
        }

        /** @var Users $userModel */
        $userModel = Users::findOne($user->id);
        if (!$userModel) {
            return null;
        }

        // ✅ SuperAdmin check (role-based)
        if ($user->can('superadmin') || strtolower($userModel->role_name ?? '') === 'superadmin') {
            return 'superadmin';
        }

        // ✅ Give PRIORITY to Group users (moved above company check)
        if (!empty($userModel->group_id)) {
            $group = Group::findOne($userModel->group_id);
            if ($group) {
                return 'group';
            }
        }

        // ✅ Company or Branch detection
        if (!empty($userModel->company_id)) {
            $company = Company::findOne($userModel->company_id);
            if ($company) {
                if (!empty($company->parent_id)) {
                    return 'branch'; // It's a branch
                }
                return 'company'; // Standalone company
            }
        }

        // Default fallback (no sidebar)
        return null;
    }

    /**
     * Render the correct sidebar partial file.
     * @param \yii\web\View $view
     * @return string
     */
    public static function renderSidebar($view)
    {
        $sidebarType = self::getSidebarType();

        if (!$sidebarType) {
            return ''; // No sidebar for unknown type
        }

        // Shared sidebar usage: superadmin and company share one
        $sharedTypes = ['superadmin', 'company'];

        if (in_array($sidebarType, $sharedTypes, true)) {
            $partialPath = "@app/views/layouts/partials/_sidebar.php";
        } else {
            // Loads _sidebar_group.php or _sidebar_branch.php dynamically
            $partialPath = "@app/views/layouts/partials/_sidebar_{$sidebarType}.php";
        }

        // Render the correct file
        return $view->renderFile(Yii::getAlias($partialPath));
    }
}
