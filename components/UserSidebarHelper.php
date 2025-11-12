<?php

namespace app\components;

use Yii;
use app\models\Users;
use app\models\Company;
use app\models\Group;

class UserSidebarHelper
{
    /**
     * Get the current user's sidebar type.
     * Returns one of: 'superadmin', 'company', 'branch', 'group', null
     */
    public static function getSidebarType()
    {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            return null; // no sidebar for guests
        }

        /** @var Users $userModel */
        $userModel = Users::findOne($user->id);
        if (!$userModel) {
            return null;
        }

        // ✅ Superadmin
        if ($user->can('superadmin')) {
            return 'superadmin';
        }

        // ✅ Check if user belongs to a company or branch
        if ($userModel->company_id) {
            $company = Company::findOne($userModel->company_id);
            if ($company) {
                if (!empty($company->parent_id)) {
                    return 'branch'; // it's a branch
                }
                return 'company'; // parent or standalone company
            }
        }

        // ✅ Check if user belongs to a group
        if ($userModel->group_id) {
            $group = Group::findOne($userModel->group_id);
            if ($group) {
                return 'group';
            }
        }

        // Default fallback
        return null;
    }

    /**
     * Render the correct sidebar partial for the current user.
     * @param \yii\web\View $view
     */
    public static function renderSidebar($view)
    {
        $sidebarType = self::getSidebarType();

        if (!$sidebarType) {
            return ''; // No sidebar
        }

        // Map shared sidebar usage:
        // superadmin + company use the same one (_sidebar.php)
        $sharedTypes = ['superadmin', 'company'];

        if (in_array($sidebarType, $sharedTypes, true)) {
            $partialPath = "@app/views/layouts/partials/_sidebar.php";
        } else {
            $partialPath = "@app/views/layouts/partials/_sidebar_{$sidebarType}.php";
        }

        return $view->renderFile(Yii::getAlias($partialPath));
    }
}
