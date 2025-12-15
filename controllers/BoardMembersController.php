<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use app\models\Boards;
use app\models\Users;
use app\models\BoardMembers;
use app\models\Company;
use yii\db\Transaction;

class BoardMembersController extends CompanyBaseController
{
    /**
     * Get accessible company IDs for current user
     */
    private function getMyAccessibleCompanyIds()
    {
        $companyId = $this->getUserCompanyId();

        // Super admin sees all
        if (Yii::$app->user->identity->isSuperAdmin()) {
            return null;
        }

        $accessibleCompanyIds = [$companyId];

        if ($companyId) {
            $userCompany = Company::findOne($companyId);
            if ($userCompany && method_exists($userCompany, 'getSubsidiaries')) {
                foreach ($userCompany->subsidiaries as $child) {
                    $accessibleCompanyIds[] = $child->id;
                }
            }
        }

        return $accessibleCompanyIds;
    }

    /**
     * Get boards for dropdown based on user access
     */
    private function getAccessibleBoards()
    {
        $query = Boards::find();
        $accessibleCompanyIds = $this->getMyAccessibleCompanyIds();

        if ($accessibleCompanyIds !== null) {
            $query->where(['company_id' => $accessibleCompanyIds]);
        }

        return $query->select(['name', 'id'])->indexBy('id')->column();
    }

    /**
     * Get users for dropdown based on user access
     */
    private function getAccessibleUsers()
    {
        $query = Users::find();
        $accessibleCompanyIds = $this->getMyAccessibleCompanyIds();

        if ($accessibleCompanyIds !== null) {
            $query->where(['company_id' => $accessibleCompanyIds]);
        }

        return $query->select(['username', 'id'])->indexBy('id')->column();
    }

    /**
     * Check if user can access a specific board
     */
    private function checkBoardAccess($boardId)
    {
        $user = Yii::$app->user->identity;
        if ($user->isSuperAdmin()) {
            return true;
        }

        $board = Boards::findOne($boardId);
        if (!$board) {
            throw new NotFoundHttpException('Board not found.');
        }

        $accessibleCompanyIds = $this->getMyAccessibleCompanyIds();
        if (!in_array($board->company_id, $accessibleCompanyIds)) {
            throw new \yii\web\ForbiddenHttpException('You do not have permission to access this board.');
        }

        return true;
    }

    /**
     * List all board members with optional board filter
     */
    public function actionIndex($board_id = null)
    {
        $query = BoardMembers::find()->joinWith('board b');

        // Filter by user's accessible companies
        $accessibleCompanyIds = $this->getMyAccessibleCompanyIds();
        if ($accessibleCompanyIds !== null) {
            $query->andWhere(['b.company_id' => $accessibleCompanyIds]);
        }

        // Filter by specific board if provided
        if ($board_id) {
            $this->checkBoardAccess($board_id);
            $query->andWhere(['b.id' => $board_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['joined_at' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'boardId' => $board_id,
        ]);
    }

    /**
     * Smart Add: Add board members with existing members pre-selected
     * Shows all users with existing members pre-selected
     */
    public function actionAd($board_id = null)
    {
        $model = new BoardMembers();

        // Preselect board if provided
        if ($board_id) {
            $this->checkBoardAccess($board_id);
            $model->board_id = $board_id;
        }

        $boards = $this->getAccessibleBoards();
        $allUsers = $this->getAccessibleUsers();

        // Get existing member IDs for this board (for pre-selection)
        $selectedUserIds = [];
        if ($model->board_id) {
            $selectedUserIds = BoardMembers::find()
                ->select('user_id')
                ->where(['board_id' => $model->board_id])
                ->column();
        }

        // Handle form submission
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('BoardMembers');
            $boardId = $post['board_id'] ?? null;
            $selectedUsers = $post['user_id'] ?? [];

            if (!$boardId) {
                Yii::$app->session->setFlash('error', 'Please select a board.');
            } elseif (empty($selectedUsers)) {
                Yii::$app->session->setFlash('error', 'Please select at least one user.');
            } else {
                $newlyAddedCount = 0;
                $alreadyMemberCount = 0;
                $errorCount = 0;

                foreach ($selectedUsers as $userId) {
                    // Check for duplicates
                    $exists = BoardMembers::find()
                        ->where(['board_id' => $boardId, 'user_id' => $userId])
                        ->exists();

                    if (!$exists) {
                        $bm = new BoardMembers();
                        $bm->board_id = $boardId;
                        $bm->user_id = $userId;
                        $bm->joined_at = date('Y-m-d H:i:s');

                        if ($bm->hasProperty('created_by') || $bm->hasAttribute('created_by')) {
                            $bm->created_by = Yii::$app->user->id;
                        }

                        if ($bm->save(false)) {
                            $newlyAddedCount++;
                            // NO ROLE ASSIGNMENT - User's existing roles remain intact
                        } else {
                            $errorCount++;
                        }
                    } else {
                        $alreadyMemberCount++;
                    }
                }

                if ($newlyAddedCount > 0) {
                    $message = "Successfully added {$newlyAddedCount} new board member(s).";
                    if ($alreadyMemberCount > 0) {
                        $message .= " {$alreadyMemberCount} user(s) were already board members.";
                    }
                    if ($errorCount > 0) {
                        $message .= " {$errorCount} failed to add.";
                    }
                    Yii::$app->session->setFlash('success', $message);

                    return $this->redirect(['index', 'board_id' => $boardId]);
                } else {
                    if ($alreadyMemberCount > 0) {
                        Yii::$app->session->setFlash('warning', "All selected users are already board members. No new members were added.");
                    } else {
                        Yii::$app->session->setFlash('error', 'No new members were added.');
                    }
                }
            }
        }

        return $this->render('ad', [
            'model' => $model,
            'boards' => $boards,
            'users' => $allUsers,
            'selectedUserIds' => $selectedUserIds,
        ]);
    }

    /**
     * Add new board members (filtered view - doesn't show existing members)
     * Part of board setup workflow - redirects to committee creation
     */
    public function actionAdd($board_id = null, $next = null)
    {
        $model = new BoardMembers();

        // Preselect board if provided
        if ($board_id) {
            $this->checkBoardAccess($board_id);
            $model->board_id = $board_id;
        }

        $boards = $this->getAccessibleBoards();
        $allUsers = $this->getAccessibleUsers();

        // Filter out existing members from dropdown
        $users = $allUsers;
        if ($model->board_id) {
            $existingMemberIds = BoardMembers::find()
                ->select('user_id')
                ->where(['board_id' => $model->board_id])
                ->column();

            foreach ($existingMemberIds as $uid) {
                unset($users[$uid]);
            }
        }

        // Handle form submission
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('BoardMembers');
            $boardId = $post['board_id'] ?? null;
            $selectedUsers = $post['user_id'] ?? [];

            if (!$boardId) {
                Yii::$app->session->setFlash('error', 'Please select a board.');
            } elseif (empty($selectedUsers)) {
                Yii::$app->session->setFlash('error', 'Please select at least one user.');
            } else {
                $successCount = 0;
                $alreadyMemberCount = 0;
                $errorCount = 0;

                foreach ($selectedUsers as $userId) {
                    // Check for duplicates
                    $exists = BoardMembers::find()
                        ->where(['board_id' => $boardId, 'user_id' => $userId])
                        ->exists();

                    if (!$exists) {
                        $bm = new BoardMembers();
                        $bm->board_id = $boardId;
                        $bm->user_id = $userId;
                        $bm->joined_at = date('Y-m-d H:i:s');
                        
                        if ($bm->hasProperty('created_by') || $bm->hasAttribute('created_by')) {
                            $bm->created_by = Yii::$app->user->id;
                        }

                        if ($bm->save(false)) {
                            $successCount++;
                            // NO ROLE ASSIGNMENT - User's existing roles remain intact
                        } else {
                            $errorCount++;
                        }
                    } else {
                        $alreadyMemberCount++;
                    }
                }

                if ($successCount > 0) {
                    $message = "Successfully added {$successCount} board member(s).";
                    if ($alreadyMemberCount > 0) {
                        $message .= " {$alreadyMemberCount} user(s) were already board members.";
                    }
                    if ($errorCount > 0) {
                        $message .= " {$errorCount} failed to add.";
                    }
                    Yii::$app->session->setFlash('success', $message);

                    // Handle next step redirect
                    if ($next === 'committee') {
                        return $this->redirect([
                            'committees/create',
                            'board_id' => $boardId,
                            'next' => 'committee-members'
                        ]);
                    }

                    return $this->redirect(['committees/create', 'board_id' => $boardId]);
                } else {
                    if ($alreadyMemberCount > 0) {
                        Yii::$app->session->setFlash('warning', "All selected users are already board members. No new members were added.");
                    } else {
                        Yii::$app->session->setFlash('error', 'No new members were added.');
                    }
                }
            }
        }

        return $this->render('add', [
            'model' => $model,
            'boards' => $boards,
            'users' => $users,
            'next' => $next,
        ]);
    }

    /**
     * Edit ALL board members for a board (batch update)
     */
    public function actionEdit($id)
    {
        // Get the board from the board member ID
        $boardMember = $this->findModel($id);
        $boardId = $boardMember->board_id;
    
        // Check access
        $this->checkBoardAccess($boardId);
    
        $boards = $this->getAccessibleBoards();
        $allUsers = $this->getAccessibleUsers();
    
        // Get existing member IDs for this board
        $selectedUserIds = BoardMembers::find()
            ->select('user_id')
            ->where(['board_id' => $boardId])
            ->column();
    
        // Handle form submission (batch update)
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $newUserIds = $post['BoardMembers']['user_id'] ?? [];
    
            if (empty($newUserIds)) {
                Yii::$app->session->setFlash('error', 'Please select at least one user.');
                return $this->refresh();
            }
    
            /** @var Transaction $transaction */
            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Delete all existing members for this board
                BoardMembers::deleteAll(['board_id' => $boardId]);
    
                // Add all selected users
                foreach ($newUserIds as $userId) {
                    // Verify user is accessible
                    if (!isset($allUsers[$userId])) {
                        throw new \Exception("Unauthorized user selection.");
                    }
    
                    $bm = new BoardMembers();
                    $bm->board_id = $boardId;
                    $bm->user_id = $userId;
                    $bm->joined_at = date('Y-m-d H:i:s');
    
                    // Set created_by if the field exists
                    if ($bm->hasProperty('created_by') || $bm->hasAttribute('created_by')) {
                        $bm->created_by = Yii::$app->user->id;
                    }
    
                    if (!$bm->save()) {
                        throw new \Exception("Failed to save board member: " . json_encode($bm->errors));
                    }
                    
                    // NO ROLE ASSIGNMENT - User's existing roles remain intact
                }
    
                $transaction->commit();
    
                Yii::$app->session->setFlash(
                    'success',
                    'Board members updated successfully. ' . count($newUserIds) . ' member(s) assigned.'
                );
    
                return $this->redirect(['index', 'board_id' => $boardId]);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to update board members: ' . $e->getMessage());
                return $this->refresh();
            }
        }
    
        return $this->render('edit', [
            'model' => $boardMember,
            'boards' => $boards,
            'users' => $allUsers,
            'selectedUserIds' => $selectedUserIds,
        ]);
    }

    /**
     * View a board member
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->checkBoardAccess($model->board_id);

        return $this->render('view', ['model' => $model]);
    }

    /**
     * Delete a board member
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkBoardAccess($model->board_id);

        // Simply delete the board membership record
        // NO role revocation - user's existing roles remain intact
        $model->delete();

        Yii::$app->session->setFlash('success', 'Board member removed successfully.');
        return $this->redirect(['index', 'board_id' => $model->board_id]);
    }

    /**
     * Find model helper
     */
    protected function findModel($id)
    {
        if (($model = BoardMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Board member not found.');
    }

    /**
     * Legacy method - redirects to index
     */
    public function actionAllBoardMembers()
    {
        return $this->redirect(['index']);
    }
}