<?php
namespace app\controllers;

use app\models\Company;
use app\models\Group;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
class GroupController extends Controller
{
    // Add a new group
    public function actionAddGroup()
    {
        $model = new Group();
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Redirect to add company immediately, passing the newly created group ID
            return $this->redirect(['company/add-subsidiary-company', 'group_id' => $model->id]);
        }
    
        return $this->render('add-group', [
            'model' => $model,
        ]);
    }
    

    public function actionIndex($group_id)
{
    // Fetch all companies under this group, including subsidiaries
    $companies = Company::find()
        ->where(['group_id' => $group_id])
        ->orderBy(['parent_id' => SORT_ASC, 'name' => SORT_ASC])
        ->all();

    $group = Group::findOne($group_id);
    if (!$group) {
        throw new NotFoundHttpException('Group not found.');
    }

    return $this->render('index', [
        'companies' => $companies,
        'group' => $group,
    ]);
}

    // Optional: list groups, edit, delete, etc.
}
