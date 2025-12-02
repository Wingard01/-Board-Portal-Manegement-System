<?php

namespace app\controllers;

use Yii;
use app\models\MeetingParticipants;
use app\models\Meetings;
use app\models\Users;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class MeetingParticipantsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Require authenticated users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists participants for a meeting
     */
    public function actionIndex($meeting_id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $meeting = Meetings::findOne([
            'id' => $meeting_id,
            'company_id' => $user->company_id // Ensure user can only see meetings from their company
        ]);
        
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found or you don't have access.");
        }

        // Get participants with user details via relation
        $participants = MeetingParticipants::find()
            ->joinWith(['user'])
            ->where(['meeting_participants.meeting_id' => $meeting_id])
            ->orderBy(['users.username' => SORT_ASC])
            ->all();

        // Get statistics - only users from the same company
        $totalUsersInCompany = Users::find()
            ->where(['company_id' => $meeting->company_id, 'status' => 'active'])
            ->count();
            
        $participationRate = $totalUsersInCompany > 0 ? 
            round((count($participants) / $totalUsersInCompany) * 100) : 0;

        return $this->render('index', [
            'meeting' => $meeting,
            'participants' => $participants,
            'totalUsersInCompany' => $totalUsersInCompany,
            'participationRate' => $participationRate
        ]);
    }

    /**
     * Add a participant to a meeting with company-based filtering
     */
    public function actionCreate($meeting_id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $meeting = Meetings::findOne([
            'id' => $meeting_id,
            'company_id' => $user->company_id // Security check
        ]);
        
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found or you don't have access.");
        }

        $model = new MeetingParticipants();
        $model->meeting_id = $meeting_id;
        
        // Get users filtered by the meeting's company only
        $users = $this->getCompanyUsers($meeting);
        
        // Get existing participant IDs to exclude or mark them
        $existingParticipantIds = MeetingParticipants::find()
            ->select('user_id')
            ->where(['meeting_id' => $meeting_id])
            ->column();

        if ($model->load(Yii::$app->request->post())) {
            // Validate that selected user belongs to the correct company
            $selectedUser = Users::findOne($model->user_id);
            
            if (!$selectedUser) {
                Yii::$app->session->setFlash('error', 'Selected user not found.');
            } elseif ($selectedUser->company_id != $meeting->company_id) {
                Yii::$app->session->setFlash('error', 'Selected user does not belong to this company.');
            } elseif (in_array($model->user_id, $existingParticipantIds)) {
                Yii::$app->session->setFlash('error', 'This user is already a participant in this meeting.');
            } elseif ($model->save()) {
                Yii::$app->session->setFlash('success', 'Participant added successfully.');
                
                // Optionally assign RBAC role if specified
                if ($model->role_name) {
                    $this->assignUserRole($model->user_id, $model->role_name);
                }
                
                return $this->redirect(['index', 'meeting_id' => $meeting_id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting,
            'users' => $users,
            'existingParticipantIds' => $existingParticipantIds
        ]);
    }

    /**
     * Delete a participant
     */
    public function actionDelete($id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $model = MeetingParticipants::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException("Participant not found.");
        }
        
        // Check if the participant's meeting belongs to user's company
        $meeting = $model->meeting;
        if (!$meeting || $meeting->company_id != $user->company_id) {
            throw new NotFoundHttpException("You don't have permission to remove this participant.");
        }
        
        $meeting_id = $model->meeting_id;
        $model->delete();
        
        Yii::$app->session->setFlash('success', 'Participant removed successfully.');
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    /**
     * Get users filtered by company only (simplified version)
     * @param Meetings $meeting
     * @return Users[]
     */
    private function getCompanyUsers($meeting)
    {
        return Users::find()
            ->where([
                'company_id' => $meeting->company_id,
                'status' => 'active' // Assuming you have a status field
            ])
            ->orderBy(['username' => SORT_ASC])
            ->all();
    }

    /**
     * Get count of users in the company
     * @param Meetings $meeting
     * @return int
     */
    private function getCompanyUsersCount($meeting)
    {
        return Users::find()
            ->where([
                'company_id' => $meeting->company_id,
                'status' => 'active'
            ])
            ->count();
    }

    /**
     * Check if user belongs to the meeting's company
     * @param Users $user
     * @param Meetings $meeting
     * @return bool
     */
    private function isUserInCompany($user, $meeting)
    {
        return $user->company_id == $meeting->company_id;
    }

    /**
     * Assign RBAC role to user
     * @param int $userId
     * @param string $roleName
     */
    private function assignUserRole($userId, $roleName)
    {
        try {
            $auth = Yii::$app->authManager;
            $role = $auth->getRole($roleName);
            
            if ($role && !$auth->checkAccess($userId, $roleName)) {
                $auth->assign($role, $userId);
            }
        } catch (\Exception $e) {
            Yii::error("Failed to assign role {$roleName} to user {$userId}: " . $e->getMessage());
        }
    }

    /**
     * Bulk add participants (optional enhancement)
     */
    public function actionBulkAdd($meeting_id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $meeting = Meetings::findOne([
            'id' => $meeting_id,
            'company_id' => $user->company_id
        ]);
        
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found or you don't have access.");
        }
        
        if (Yii::$app->request->isPost) {
            $userIds = Yii::$app->request->post('user_ids', []);
            $addedCount = 0;
            
            foreach ($userIds as $userId) {
                // Check if already a participant
                $existing = MeetingParticipants::find()
                    ->where(['meeting_id' => $meeting_id, 'user_id' => $userId])
                    ->exists();
                
                if (!$existing) {
                    $model = new MeetingParticipants();
                    $model->meeting_id = $meeting_id;
                    $model->user_id = $userId;
                    $model->rsvp_status = 'tentative'; // Default
                    
                    if ($model->save()) {
                        $addedCount++;
                    }
                }
            }
            
            Yii::$app->session->setFlash('success', "Successfully added {$addedCount} participants.");
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }
        
        $users = $this->getCompanyUsers($meeting);
        $existingParticipantIds = MeetingParticipants::find()
            ->select('user_id')
            ->where(['meeting_id' => $meeting_id])
            ->column();
        
        return $this->render('bulk-add', [
            'meeting' => $meeting,
            'users' => $users,
            'existingParticipantIds' => $existingParticipantIds
        ]);
    }
}