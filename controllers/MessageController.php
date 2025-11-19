<?php
namespace app\controllers;

use Yii;
use app\models\Message;
use app\models\MessageThread;
use app\models\MessageThreadParticipant;
use app\models\User;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\db\Exception;
use yii\filters\AccessControl;

class MessageController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        try {
            // Get user's threads
            $threads = MessageThread::find()
                ->joinWith(['participants', 'lastMessage.sender'])
                ->where(['message_thread_participants.user_id' => Yii::$app->user->id])
                ->orderBy(['message_threads.created_at' => SORT_DESC])
                ->all();

            return $this->render('index', [
                'threads' => $threads,
            ]);
        } catch (Exception $e) {
            Yii::error('Error loading messages: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error loading messages. Please check if database tables are properly set up.');
            return $this->render('index', ['threads' => []]);
        }
    }

    public function actionView($id)
    {
        try {
            $thread = $this->findThread($id);
            
            // Mark messages as read
            Message::updateAll(
                ['status' => Message::STATUS_READ],
                ['thread_id' => $id, 'receiver_id' => Yii::$app->user->id, 'status' => Message::STATUS_UNREAD]
            );

            $newMessage = new Message();
            $newMessage->thread_id = $id;
            $newMessage->sender_id = Yii::$app->user->id;
            $newMessage->receiver_id = $this->getOtherParticipantId($thread);

            if ($newMessage->load(Yii::$app->request->post())) {
                if ($newMessage->save()) {
                    Yii::$app->session->setFlash('success', 'Message sent successfully.');
                    return $this->refresh();
                } else {
                    Yii::$app->session->setFlash('error', 'Error sending message. Please try again.');
                }
            }

            return $this->render('view', [
                'thread' => $thread,
                'newMessage' => $newMessage,
            ]);
        } catch (NotFoundHttpException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['index']);
        } catch (Exception $e) {
            Yii::error('Error viewing thread: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error loading conversation.');
            return $this->redirect(['index']);
        }
    }

    public function actionCompose($user_id = null)
    {
        $model = new Message();
        $model->sender_id = Yii::$app->user->id;

        if ($user_id) {
            $model->receiver_id = $user_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Message sent successfully.');
                    return $this->redirect(['index']);
                } else {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Error sending message. Please check your input.');
                }
            } catch (Exception $e) {
                $transaction->rollBack();
                Yii::error('Error sending message: ' . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Error sending message. Please try again.');
            }
        }

        $users = $this->getAvailableUsers();

        return $this->render('compose', [
            'model' => $model,
            'users' => $users,
        ]);
    }

    public function actionStartThread()
    {
        $thread = new MessageThread();
        $thread->created_by = Yii::$app->user->id;

        if ($thread->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($thread->save()) {
                    // Add creator as participant
                    $creatorParticipant = new MessageThreadParticipant();
                    $creatorParticipant->thread_id = $thread->id;
                    $creatorParticipant->user_id = Yii::$app->user->id;
                    if (!$creatorParticipant->save()) {
                        throw new Exception('Failed to add creator to thread');
                    }

                    // Add selected participants
                    $participants = Yii::$app->request->post('participants', []);
                    foreach ($participants as $userId) {
                        $participant = new MessageThreadParticipant();
                        $participant->thread_id = $thread->id;
                        $participant->user_id = $userId;
                        if (!$participant->save()) {
                            throw new Exception('Failed to add participant to thread');
                        }
                    }

                    // Create initial message if provided
                    $initialMessage = Yii::$app->request->post('initial_message');
                    if (!empty($initialMessage)) {
                        $message = new Message();
                        $message->thread_id = $thread->id;
                        $message->sender_id = Yii::$app->user->id;
                        $message->receiver_id = $this->getOtherParticipantId($thread);
                        $message->message = $initialMessage;
                        if (!$message->save()) {
                            throw new Exception('Failed to create initial message');
                        }
                    }

                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Thread created successfully.');
                    return $this->redirect(['view', 'id' => $thread->id]);
                } else {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Error creating thread. Please check your input.');
                }
            } catch (Exception $e) {
                $transaction->rollBack();
                Yii::error('Error creating thread: ' . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Error creating thread: ' . $e->getMessage());
            }
        }

        $users = $this->getAvailableUsers();

        return $this->render('start-thread', [
            'thread' => $thread,
            'users' => $users,
        ]);
    }

    public function actionDeleteThread($id)
    {
        try {
            $thread = $this->findThread($id);
            
            // Check if user is the creator or has permission
            if ($thread->created_by != Yii::$app->user->id) {
                Yii::$app->session->setFlash('error', 'You can only delete threads you created.');
                return $this->redirect(['index']);
            }

            if ($thread->delete()) {
                Yii::$app->session->setFlash('success', 'Thread deleted successfully.');
            } else {
                Yii::$app->session->setFlash('error', 'Error deleting thread.');
            }
        } catch (NotFoundHttpException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        } catch (Exception $e) {
            Yii::error('Error deleting thread: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error deleting thread.');
        }

        return $this->redirect(['index']);
    }

    public function actionMarkAllAsRead()
    {
        try {
            $updated = Message::updateAll(
                ['status' => Message::STATUS_READ],
                ['receiver_id' => Yii::$app->user->id, 'status' => Message::STATUS_UNREAD]
            );

            if ($updated > 0) {
                Yii::$app->session->setFlash('success', "Marked {$updated} messages as read.");
            } else {
                Yii::$app->session->setFlash('info', 'No unread messages found.');
            }
        } catch (Exception $e) {
            Yii::error('Error marking messages as read: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error marking messages as read.');
        }

        return $this->redirect(['index']);
    }

    // public function actionGetUnreadCount()
    // {
    //     Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
    //     try {
    //         $count = Message::find()
    //             ->where(['receiver_id' => Yii::$app->user->id, 'status' => Message::STATUS_UNREAD])
    //             ->count();

    //         return ['count' => $count];
    //     } catch (Exception $e) {
    //         Yii::error('Error getting unread count: ' . $e->getMessage());
    //         return ['count' => 0];
    //     }
    // }

    public function actionGetRecentMessages()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        try {
            $messages = Message::find()
                ->joinWith(['sender', 'thread'])
                ->where(['receiver_id' => Yii::$app->user->id])
                ->andWhere(['IS NOT', 'thread_id', null])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit(5)
                ->all();

            $result = [];
            foreach ($messages as $message) {
                $result[] = [
                    'id' => $message->id,
                    'thread_id' => $message->thread_id,
                    'sender' => $message->sender ? $message->sender->username : 'Unknown',
                    'message' => \yii\helpers\StringHelper::truncateWords($message->message, 10),
                    'time' => $message->getTimeAgo(),
                    'status' => $message->status,
                    'thread_subject' => $message->thread ? $message->thread->subject : 'Direct Message',
                ];
            }

            return $result;
        } catch (Exception $e) {
            Yii::error('Error getting recent messages: ' . $e->getMessage());
            return [];
        }
    }

    public function actionSearchUsers($q = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        try {
            $users = User::find()
                ->select(['id', 'username', 'email', 'first_name', 'last_name'])
                ->where(['<>', 'id', Yii::$app->user->id])
                ->andWhere(['company_id' => Yii::$app->user->identity->company_id])
                ->andWhere(['or',
                    ['like', 'username', $q],
                    ['like', 'email', $q],
                    ['like', 'first_name', $q],
                    ['like', 'last_name', $q]
                ])
                ->limit(10)
                ->all();

            $result = [];
            foreach ($users as $user) {
                $result[] = [
                    'id' => $user->id,
                    'text' => $user->getFullName() . ' (' . $user->email . ')',
                ];
            }

            return $result;
        } catch (Exception $e) {
            Yii::error('Error searching users: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Find thread by ID with access control
     */
    protected function findThread($id)
    {
        $thread = MessageThread::find()
            ->joinWith(['participants'])
            ->where(['message_threads.id' => $id, 'message_thread_participants.user_id' => Yii::$app->user->id])
            ->one();

        if ($thread !== null) {
            return $thread;
        }

        throw new NotFoundHttpException('The requested thread does not exist or you do not have access to it.');
    }

    /**
     * Get available users for messaging (same company, excluding current user)
     */
    protected function getAvailableUsers()
    {
        return User::find()
            ->where(['<>', 'id', Yii::$app->user->id])
            ->andWhere(['company_id' => Yii::$app->user->identity->company_id])
            ->orderBy(['username' => SORT_ASC])
            ->all();
    }

    /**
     * Get the other participant ID in a thread (for direct messages)
     */
    protected function getOtherParticipantId($thread)
    {
        foreach ($thread->participants as $participant) {
            if ($participant->user_id != Yii::$app->user->id) {
                return $participant->user_id;
            }
        }
        return null;
    }

    /**
     * Get user's recent contacts
     */
    public function actionGetRecentContacts()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        try {
            // Get users you've recently messaged or been messaged by
            $recentContacts = Message::find()
                ->select(['user_id' => 'CASE WHEN sender_id = :current_user THEN receiver_id ELSE sender_id END'])
                ->addSelect(['MAX(created_at) as last_contact'])
                ->where(['or', ['sender_id' => Yii::$app->user->id], ['receiver_id' => Yii::$app->user->id]])
                ->params([':current_user' => Yii::$app->user->id])
                ->groupBy('user_id')
                ->orderBy(['last_contact' => SORT_DESC])
                ->limit(10)
                ->asArray()
                ->all();

            $userIds = array_column($recentContacts, 'user_id');
            $users = User::find()
                ->where(['id' => $userIds])
                ->indexBy('id')
                ->all();

            $result = [];
            foreach ($recentContacts as $contact) {
                if (isset($users[$contact['user_id']])) {
                    $user = $users[$contact['user_id']];
                    $result[] = [
                        'id' => $user->id,
                        'name' => $user->getFullName(),
                        'email' => $user->email,
                        'last_contact' => $contact['last_contact'],
                    ];
                }
            }

            return $result;
        } catch (Exception $e) {
            Yii::error('Error getting recent contacts: ' . $e->getMessage());
            return [];
        }
    }
    public function actionGetUnreadCount()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    try {
        $count = Message::find()
            ->where(['receiver_id' => Yii::$app->user->id, 'status' => Message::STATUS_UNREAD])
            ->count();

        return ['count' => $count];
    } catch (\Exception $e) {
        Yii::error('Error getting unread count: ' . $e->getMessage());
        return ['count' => 0];
    }
}

}