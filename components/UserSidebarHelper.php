<?php

namespace app\components;

use Yii;
use app\models\Users;
use app\models\Company;

class UserSidebarHelper
{
    /**
     * Determine the correct sidebar type for the logged-in user.
     * Possible values: 'superadmin', 'company', null
     */
    public static function getSidebarType()
    {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            return null;
        }

        /** @var Users $userModel */
        $userModel = Users::findOne($user->id);
        if (!$userModel) {
            return null;
        }

        // SUPERADMIN SIDEBAR
        if ($user->can('superadmin') || strtolower($userModel->role_name ?? '') === 'superadmin') {
            return 'superadmin';
        }

        // COMPANY SIDEBAR (all company users, regardless of parent/child)
        if (!empty($userModel->company_id)) {
            $company = Company::findOne($userModel->company_id);
            if ($company) {
                return 'company';
            }
        }

        // No sidebar for anything else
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
            return '';
        }

        // SUPERADMIN AND COMPANY BOTH USE THE SAME SIDEBAR (shared)
        $sharedSidebar = "@app/views/layouts/partials/_sidebar.php";

        return $view->renderFile(Yii::getAlias($sharedSidebar));
    }
}
