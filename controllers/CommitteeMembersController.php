<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\CommitteeMembers;
use app\models\Committees;
use app\models\Boards;
use app\models\Users;
use app\models\AuthItem;
use app\models\BoardMembers;
use app\models\Company;

class CommitteeMembersController extends CompanyBaseController
{
    /**
     * LIST COMMITTEE MEMBERS
     */
    public function actionIndex($committee_id = null)
    {
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        $query = CommitteeMembers::find()
            ->joinWith(['committee c', 'committee.board b'])
            ->andWhere(['b.company_id' => $companyIds]);

        if ($committee_id) {
            $query->andWhere(['committee_id' => $committee_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['joined_at' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'committee_id' => $committee_id,
        ]);
    }

    /**
 * Get users by committee (AJAX)
 */
public function actionGetUsersByCommittee($committee_id = null)
{
    if (!$committee_id) {
        return '<option value="">Select a committee first</option>';
    }
    
    $committee = Committees::findOne($committee_id);
    if (!$committee || !$committee->board) {
        return '<option value="">Committee not found</option>';
    }
    
    // Get users only from the board's company (your current logic)
    $users = Users::find()
        ->where(['company_id' => $committee->board->company_id])
        ->select(['username', 'id'])
        ->orderBy(['username' => SORT_ASC])
        ->asArray()
        ->all();
    
    $html = '<option value="">Select Users</option>';
    foreach ($users as $user) {
        $html .= '<option value="' . $user['id'] . '">' . Html::encode($user['username']) . '</option>';
    }
    
    if (empty($users)) {
        $html = '<option value="">No users found in this company</option>';
    }
    
    return $html;
}
    /**
     * ADD COMMITTEE MEMBER
     */
    public function actionAdd($committee_id = null, $next = null)
    {
        $model = new CommitteeMembers();
        $model->committee_id = $committee_id;
    
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);
    
        /** Get board_id from committee for cancel button */
        $board_id = null;
        if ($committee_id) {
            $committee = Committees::findOne($committee_id);
            if ($committee && $committee->board) {
                $board_id = $committee->board_id;
            }
        }
    
        /** Committees List - include all accessible committees */
        $committees = Committees::find()
            ->joinWith('board b')
            ->where(['b.company_id' => $companyIds])
            ->select(['committees.name', 'committees.id'])
            ->indexBy('id')
            ->column();
    
        /** Users List - Get users who are board members of the committee's board */
        $users = [];
        if ($committee_id) {
            // Get the committee to find its board
            $committee = Committees::findOne($committee_id);
            if ($committee && $committee->board) {
                // Get user IDs who are board members of this specific board
                $boardMemberUserIds = BoardMembers::find()
                    ->where(['board_id' => $committee->board_id])
                    ->select('user_id')
                    ->column();
                
                if (!empty($boardMemberUserIds)) {
                    // Get users who are board members
                    $users = Users::find()
                        ->where(['id' => $boardMemberUserIds])
                        ->select(['username', 'id'])
                        ->indexBy('id')
                        ->column();
                }
            }
        } else {
            // If no committee selected yet, show empty
            $users = [];
        }
    
        /** SAVE - Handle multiple users */
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('CommitteeMembers');
            $committeeId = $post['committee_id'] ?? $committee_id;
            
            // Get users as array (from multi-select)
            $selectedUsers = $post['user_id'] ?? [];
            if (!is_array($selectedUsers)) {
                $selectedUsers = [$selectedUsers];
            }
    
            $successCount = 0;
            $errorMessages = [];
    
            if ($committeeId && !empty($selectedUsers)) {
                foreach ($selectedUsers as $userId) {
                    // Check for duplicate
                    if (!CommitteeMembers::find()
                        ->where(['committee_id' => $committeeId, 'user_id' => $userId])
                        ->exists()) {
                        
                        $cm = new CommitteeMembers();
                        $cm->committee_id = $committeeId;
                        $cm->user_id = $userId;
                        
                        if ($cm->save()) {
                            $successCount++;
                        } else {
                            $errorMessages[] = "Failed to add user ID: $userId";
                        }
                    } else {
                        $errorMessages[] = "User is already a member of this committee";
                    }
                }
    
                if ($successCount > 0) {
                    Yii::$app->session->setFlash('success', 
                        "Successfully added $successCount member(s) to the committee.");
                }
    
                if (!empty($errorMessages)) {
                    Yii::$app->session->setFlash('error', 
                        implode('<br>', array_slice($errorMessages, 0, 5)) . 
                        (count($errorMessages) > 5 ? '<br>... and ' . (count($errorMessages) - 5) . ' more' : ''));
                }
    
                // ALWAYS redirect to the board's view page
                $committee = Committees::findOne($committeeId);
                if ($committee && $committee->board_id) {
                    return $this->redirect(['boards/view', 'id' => $committee->board_id]);
                } else {
                    return $this->redirect(['boards/index']);
                }
            } else {
                Yii::$app->session->setFlash('error', 
                    'Please select a committee and at least one user.');
            }
        }
    
        return $this->render('add', [
            'model'       => $model,
            'committees'  => $committees,
            'users'       => $users,
            'next'        => $next,
            'committee_id' => $committee_id,
            'board_id'    => $board_id,
        ]);
    }

    /**
     * EDIT COMMITTEE MEMBER
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->committee->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You are not allowed to edit this member.');
        }

        $committees = Committees::find()
            ->joinWith('board b')
            ->where(['b.company_id' => $companyIds])
            ->select(['committees.name', 'committees.id'])
            ->indexBy('id')
            ->column();

        $users = Users::find()
            ->where(['company_id' => $companyIds])
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();

        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            Yii::$app->session->setFlash('success', 'Committee member updated successfully.');
            return $this->redirect(['index', 'committee_id' => $model->committee_id]);
        }

        return $this->render('edit', [
            'model'      => $model,
            'committees' => $committees,
            'users'      => $users,
            'roles'      => $roles,
        ]);
    }


    /**
     * DELETE COMMITTEE MEMBER
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $committee_id = $model->committee_id;

        $model->delete();
        Yii::$app->session->setFlash('success', 'Committee member deleted successfully.');

        return $this->redirect(['index', 'committee_id' => $committee_id]);
    }


    /**
     * FIND MODEL
     */
    protected function findModel($id)
    {
        if (($model = CommitteeMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee member not found.');
    }


    /**
     * ACCESSIBLE COMPANY TREE
     */
    protected function getAccessibleCompanyIds($companyId)
    {
        $ids = [$companyId];

        $children = Company::find()
            ->where(['parent_id' => $companyId])
            ->select('id')
            ->column();

        if ($children) {
            $ids = array_merge($ids, $children);
        }

        return $ids;
    }
}
