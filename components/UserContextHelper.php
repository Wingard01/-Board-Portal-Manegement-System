<?php

namespace app\components;

use Yii;
use app\models\Company;
use app\models\Group;
use app\models\Users;

class UserContextHelper
{
    /**
     * Get the current context (scope) of the logged-in user.
     * Returns: ['type' => 'company'|'branch'|'group'|'superadmin', 'id' => int|null]
     */
    public static function getCurrentContext()
    {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            return ['type' => null, 'id' => null];
        }

        $identity = $user->identity;

        // 🧠 Superadmin can access everything
        if (Yii::$app->user->can('superadmin')) {
            return ['type' => 'superadmin', 'id' => null];
        }

        // 🎯 Group user
        if ($identity->group_id) {
            return ['type' => 'group', 'id' => $identity->group_id];
        }

        // 🏢 Company or Branch user
        if ($identity->company_id) {
            $company = Company::findOne($identity->company_id);
            if ($company) {
                return [
                    'type' => $company->parent_id ? 'branch' : 'company',
                    'id' => $company->id,
                ];
            }
        }

        // Default fallback
        return ['type' => null, 'id' => null];
    }
}
