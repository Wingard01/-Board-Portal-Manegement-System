<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Company;
use app\models\Group;

class GroupController extends Controller
{
    /**
     * Add a new group
     */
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

    /**
     * Display all companies under a group
     */
    public function actionIndex($group_id)
    {
        // Ensure the group exists
        $group = Group::findOne($group_id);
        if (!$group) {
            throw new NotFoundHttpException('Group not found.');
        }

        // Fetch all companies under this group, including their parent relationships
        $companies = Company::find()
            ->where(['group_id' => $group_id])
            ->orderBy(['parent_id' => SORT_ASC, 'name' => SORT_ASC])
            ->with(['parentCompany']) // eager load relation
            ->all();

        return $this->render('index', [
            'companies' => $companies,
            'group' => $group,
        ]);
    }

    public function actionAllGroups()
{
    // Fetch all groups, optionally ordered by name
    $groups = Group::find()->orderBy(['name' => SORT_ASC])->all();

    return $this->render('all-groups', [
        'groups' => $groups,
    ]);
}

}
