<?php

namespace app\controllers;

use app\models\User;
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

 public function actionCreate($meeting_id)
{
    $meeting = $this->findMeetingModel($meeting_id);
    $user = Yii::$app->user->identity;
    
    // Check if user has access to this meeting (company check)
    if ($meeting->company_id != $user->company_id) {
        throw new \yii\web\ForbiddenHttpException('You are not authorized to add participants to this meeting.');
    }
    
    $model = new MeetingParticipants();
    $model->meeting_id = $meeting_id;
    
    // Get all users from the same company
    $users = User::find()->where(['company_id' => $meeting->company_id])->all();
    
    // Get existing participant IDs to show as already added
    $existingParticipantIds = MeetingParticipants::find()
        ->where(['meeting_id' => $meeting_id])
        ->select('user_id')
        ->column();
    
    if ($model->load(Yii::$app->request->post())) {
        // Check if user is already a participant
        $existingParticipant = MeetingParticipants::find()
            ->where(['meeting_id' => $meeting_id, 'user_id' => $model->user_id])
            ->one();
            
        if ($existingParticipant) {
            Yii::$app->session->setFlash('error', 'This user is already a participant in this meeting.');
            return $this->refresh();
        }
        
        // Set default values if not provided
        if (empty($model->rsvp_status)) {
            $model->rsvp_status = 'tentative';
        }
        
        if (empty($model->attendance_status)) {
            $model->attendance_status = 'pending';
        }
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Participant added successfully.');
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to add participant. Please check the form.');
        }
    }
    
    return $this->render('create', [
        'model' => $model,
        'meeting' => $meeting,
        'users' => $users,
        'existingParticipantIds' => $existingParticipantIds,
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
    /**
 * Finds the Meeting model based on its primary key value.
 * If the model is not found, a 404 HTTP exception will be thrown.
 * @param integer $id
 * @return Meetings the loaded model
 * @throws NotFoundHttpException if the model cannot be found
 */
protected function findMeetingModel($id)
{
    $model = Meetings::findOne($id);
    if ($model !== null) {
        return $model;
    }
    throw new NotFoundHttpException('The requested meeting does not exist.');
}
}