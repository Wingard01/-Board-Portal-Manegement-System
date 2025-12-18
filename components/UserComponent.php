<?php
namespace app\components;

use Yii;
use yii\base\Component;

class UserComponent extends Component
{
    /**
     * Check if current logged-in user is super admin
     *
     * @return bool
     */
    public static function isSuperAdmin(): bool
    {
        /** @var \app\models\User|\app\models\Users|null $user */
        $user = Yii::$app->user->identity;

        return $user ? $user->isSuperAdmin() : false;
    }

    /**
     * Get current user's company ID (handles superadmin / guest)
     *
     * @return int|null
     */
    public static function getCompanyId(): ?int
    {
        /** @var \app\models\User|\app\models\Users|null $user */
        $user = Yii::$app->user->identity;

        if (!$user) {
            return null;
        }

        // If superadmin, try session > request > user->company_id
        if ($user->isSuperAdmin()) {
            return Yii::$app->session->get('company_id')
                ?? Yii::$app->request->get('company_id')
                ?? ($user->company_id ?? null);
        }

        // Regular user: session > user->company_id
        return Yii::$app->session->get('company_id') ?? ($user->company_id ?? null);
    }
}
