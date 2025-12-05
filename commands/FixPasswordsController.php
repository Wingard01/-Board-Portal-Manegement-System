<?php
namespace app\commands;

use yii\console\Controller;
use app\models\User;

class FixPasswordsController extends Controller
{
    /**
     * Hash plain-text passwords for all users
     */
    public function actionIndex()
    {
        $users = User::find()->all();
        foreach ($users as $user) {
            // Only hash if not already hashed
            if (strpos($user->password_hash, '$2y$') !== 0) {
                echo "Hashing password for: {$user->username}\n";
                $user->setPassword($user->password_hash); // will hash
                $user->save(false);
            }
        }
        echo "All passwords updated.\n";
    }
}
