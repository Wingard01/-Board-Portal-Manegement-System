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
public function actionSendInvitations($meeting_id)
{
    $meeting = Meetings::findOne($meeting_id);
    if (!$meeting) {
        throw new NotFoundHttpException('The requested meeting does not exist.');
    }

    $participants = MeetingParticipants::find()
        ->where(['meeting_id' => $meeting_id])
        ->with(['user'])
        ->all();

    if (empty($participants)) {
        Yii::$app->session->setFlash('warning', 'No participants found to send invitations to.');
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    // Count participants with email addresses
    $participantsWithEmail = array_filter($participants, function($participant) {
        return $participant->user && $participant->user->email;
    });

    // Handle form submission
    if (Yii::$app->request->isPost) {
        $subject = Yii::$app->request->post('subject', "Meeting Invitation: {$meeting->title}");
        $message = Yii::$app->request->post('message', '');
        
        $successCount = 0;
        $failedCount = 0;
        $failedEmails = [];

        foreach ($participantsWithEmail as $participant) {
            try {
                // Send email to each participant
                $emailSent = Yii::$app->mailer->compose()
                    ->setTo($participant->user->email)
                    ->setSubject($subject)
                    ->setHtmlBody($this->renderPartial('_invitation_email', [
                        'meeting' => $meeting,
                        'participant' => $participant,
                        'customMessage' => $message,
                    ]))
                    ->send();

                if ($emailSent) {
                    $successCount++;
                    
                    // Update participant's invitation status
                    $participant->invitation_sent_at = new \yii\db\Expression('NOW()');
                    $participant->invitation_sent_by = Yii::$app->user->id;
                    $participant->save(false, ['invitation_sent_at', 'invitation_sent_by']);
                } else {
                    $failedCount++;
                    $failedEmails[] = $participant->user->email;
                }
            } catch (\Exception $e) {
                $failedCount++;
                $failedEmails[] = $participant->user->email;
                Yii::error("Failed to send invitation to {$participant->user->email}: " . $e->getMessage());
            }
        }

        if ($successCount > 0) {
            Yii::$app->session->setFlash('success', 
                "Successfully sent invitations to {$successCount} participant(s)."
            );
        }
        
        if ($failedCount > 0) {
            Yii::$app->session->setFlash('error', 
                "Failed to send invitations to {$failedCount} participant(s)." . 
                ($failedEmails ? "<br>Failed emails: " . implode(', ', $failedEmails) : '')
            );
        }

        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    return $this->render('send-invitations', [
        'meeting' => $meeting,
        'participants' => $participants,
        'participantsWithEmail' => $participantsWithEmail,
    ]);
}
/**
 * Updates an existing MeetingParticipants model.
 * If update is successful, the browser will be redirected to the 'index' page.
 * @param integer $id
 * @return mixed
 * @throws NotFoundHttpException if the model cannot be found
 */
public function actionUpdate($id)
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
        throw new NotFoundHttpException("You don't have permission to update this participant.");
    }
    
    // Get the meeting for context
    $meeting = Meetings::findOne($model->meeting_id);
    
    if (!$meeting) {
        throw new NotFoundHttpException("Meeting not found.");
    }
    
    // Load the user details for display
    $participantUser = User::findOne($model->user_id);
    
    if ($model->load(Yii::$app->request->post())) {
        // Validate the model
        if ($model->validate()) {
            // If attendance status is changed to "attended", update timestamp
            if ($model->isAttributeChanged('attendance_status') && $model->attendance_status === 'attended') {
                $model->attended_at = new \yii\db\Expression('NOW()');
            }
            
            // If attendance status is changed from "attended" to something else, clear timestamp
            if ($model->isAttributeChanged('attendance_status') && $model->attendance_status !== 'attended' && $model->attended_at) {
                $model->attended_at = null;
            }
            
            // If RSVP status is changed to "confirmed" or "declined", update timestamp
            if ($model->isAttributeChanged('rsvp_status') && in_array($model->rsvp_status, ['confirmed', 'declined'])) {
                $model->rsvp_responded_at = new \yii\db\Expression('NOW()');
            }
            
            // If RSVP status is changed from "confirmed" or "declined" to something else, clear timestamp
            if ($model->isAttributeChanged('rsvp_status') && !in_array($model->rsvp_status, ['confirmed', 'declined']) && $model->rsvp_responded_at) {
                $model->rsvp_responded_at = null;
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Participant information updated successfully.');
                return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update participant information.');
            }
        }
    }
    
    // Define available status options
    $rsvpStatusOptions = [
        'pending' => 'Pending',
        'tentative' => 'Tentative',
        'confirmed' => 'Confirmed',
        'declined' => 'Declined',
        'maybe' => 'Maybe',
    ];
    
    $attendanceStatusOptions = [
        'pending' => 'Pending',
        'present' => 'Present',
        'absent' => 'Absent',
        'excused' => 'Excused',
        'late' => 'Late',
        'left_early' => 'Left Early',
        'attended' => 'Attended',
    ];
    
    return $this->render('update', [
        'model' => $model,
        'meeting' => $meeting,
        'participantUser' => $participantUser,
        'rsvpStatusOptions' => $rsvpStatusOptions,
        'attendanceStatusOptions' => $attendanceStatusOptions,
    ]);
}

/**
 * Quick update action for updating single fields via AJAX (optional)
 */
public function actionQuickUpdate($id)
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $user = Yii::$app->user->identity;
    if (!$user) {
        return ['success' => false, 'message' => 'Authentication required.'];
    }
    
    $model = MeetingParticipants::findOne($id);
    
    if (!$model) {
        return ['success' => false, 'message' => 'Participant not found.'];
    }
    
    // Check if the participant's meeting belongs to user's company
    $meeting = $model->meeting;
    if (!$meeting || $meeting->company_id != $user->company_id) {
        return ['success' => false, 'message' => 'Permission denied.'];
    }
    
    $field = Yii::$app->request->post('field');
    $value = Yii::$app->request->post('value');
    
    // Validate field
    $allowedFields = ['rsvp_status', 'attendance_status', 'role', 'notes'];
    if (!in_array($field, $allowedFields)) {
        return ['success' => false, 'message' => 'Invalid field.'];
    }
    
    // Update the field
    $model->$field = $value;
    
    // Handle timestamps for certain status changes
    if ($field === 'attendance_status' && $value === 'attended') {
        $model->attended_at = new \yii\db\Expression('NOW()');
    }
    
    if ($field === 'rsvp_status' && in_array($value, ['confirmed', 'declined'])) {
        $model->rsvp_responded_at = new \yii\db\Expression('NOW()');
    }
    
    if ($model->save()) {
        return ['success' => true, 'message' => 'Updated successfully.'];
    } else {
        return ['success' => false, 'message' => 'Update failed.', 'errors' => $model->errors];
    }
}

/**
 * Action to update multiple participants at once (bulk update)
 */
public function actionBulkUpdate($meeting_id)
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
    
    // Get all participants for this meeting
    $participants = MeetingParticipants::find()
        ->where(['meeting_id' => $meeting_id])
        ->with(['user'])
        ->all();
    
    if (Yii::$app->request->isPost) {
        $participantData = Yii::$app->request->post('participants', []);
        $updatedCount = 0;
        
        foreach ($participants as $participant) {
            if (isset($participantData[$participant->id])) {
                $data = $participantData[$participant->id];
                
                // Update RSVP status if provided
                if (isset($data['rsvp_status'])) {
                    $participant->rsvp_status = $data['rsvp_status'];
                    
                    // Update timestamp for confirmed/declined
                    if (in_array($data['rsvp_status'], ['confirmed', 'declined'])) {
                        $participant->rsvp_responded_at = new \yii\db\Expression('NOW()');
                    }
                }
                
                // Update attendance status if provided
                if (isset($data['attendance_status'])) {
                    $participant->attendance_status = $data['attendance_status'];
                    
                    // Update timestamp for attended
                    if ($data['attendance_status'] === 'attended') {
                        $participant->attended_at = new \yii\db\Expression('NOW()');
                    }
                }
                
                // Update role if provided
                if (isset($data['role'])) {
                    $participant->role = $data['role'];
                }
                
                if ($participant->save(false)) {
                    $updatedCount++;
                }
            }
        }
        
        Yii::$app->session->setFlash('success', "Successfully updated {$updatedCount} participants.");
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }
    
    // Define status options
    $rsvpStatusOptions = [
        'pending' => 'Pending',
        'tentative' => 'Tentative',
        'confirmed' => 'Confirmed',
        'declined' => 'Declined',
    ];
    
    $attendanceStatusOptions = [
        'pending' => 'Pending',
        'present' => 'Present',
        'absent' => 'Absent',
        'excused' => 'Excused',
    ];
    
    $roleOptions = [
        'participant' => 'Participant',
        'chairperson' => 'Chairperson',
        'secretary' => 'Secretary',
        'presenter' => 'Presenter',
        'guest' => 'Guest',
    ];
    
    return $this->render('bulk-update', [
        'meeting' => $meeting,
        'participants' => $participants,
        'rsvpStatusOptions' => $rsvpStatusOptions,
        'attendanceStatusOptions' => $attendanceStatusOptions,
        'roleOptions' => $roleOptions,
    ]);
}
}