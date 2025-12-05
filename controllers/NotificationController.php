<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\Notification;
use app\components\NotificationService;

class NotificationController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Only authenticated users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'mark-read' => ['POST'],
                    'mark-all-read' => ['POST'],
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all notifications for current user
     * 
     * @return string
     */
    public function actionIndex()
    {
        $query = Notification::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['is_read' => SORT_ASC, 'created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    } 
     
    /**
     * View a single notification and mark it as read
     * 
     * @param int $id
     * @return string|Response
     */
    /* public function actionView($id)
    {
        //$notification = $this->findModel($id);
        
        // Mark as read
        $notification->markAsRead();

        // If notification has a link, redirect there
        if ($notification->link) {
            return $this->redirect($notification->link);
        }

        // Otherwise show notification details
        return $this->render('view', [
            'model' => $notification,
        ]);
    } */
   
   public function actionView($id)
{
    $model = $this->findModel($id);
    
    return $this->render('view', [
        'model' => $model,
    ]);
}

    /**
     * Mark a single notification as read (AJAX)
     * Called from navbar when notification is clicked
     * 
     * @return array JSON response
     */
    public function actionMarkRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $notificationId = Yii::$app->request->post('id');
        
        if (!$notificationId) {
            return [
                'success' => false,
                'message' => 'Notification ID is required',
            ];
        }

        $notification = Notification::findOne([
            'id' => $notificationId,
            'user_id' => Yii::$app->user->id, // Security: only mark own notifications
        ]);

        if (!$notification) {
            return [
                'success' => false,
                'message' => 'Notification not found',
            ];
        }

        if ($notification->markAsRead()) {
            $unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);
            
            return [
                'success' => true,
                'message' => 'Notification marked as read',
                'unreadCount' => $unreadCount,
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to mark notification as read',
        ];
    }

    /**
     * Mark all notifications as read
     * 
     * @return array JSON response
     */
    public function actionMarkAllRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $updatedCount = NotificationService::markAllAsRead(Yii::$app->user->id);

        return [
            'success' => true,
            'message' => "Marked {$updatedCount} notifications as read",
            'updatedCount' => $updatedCount,
            'unreadCount' => 0,
        ];
    }

    /**
     * Get notifications for AJAX polling (navbar refresh)
     * Called every 30 seconds by navbar JavaScript
     * 
     * @return array JSON response
     */
    public function actionGetNotifications()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);
        $notifications = NotificationService::getRecentNotifications(Yii::$app->user->id, 5);

        $notificationData = [];
        foreach ($notifications as $notification) {
            $notificationData[] = [
                'id' => $notification->id,
                'title' => $notification->title,
                'message' => $notification->message,
                'link' => $notification->link,
                'type' => $notification->type,
                'is_read' => $notification->is_read,
                'created_at' => Yii::$app->formatter->asRelativeTime($notification->created_at),
                'icon_class' => $notification->getIconClass(),
                'bg_class' => $notification->getBgClass(),
            ];
        }

        return [
            'success' => true,
            'unreadCount' => $unreadCount,
            'notifications' => $notificationData,
        ];
    }

    /**
     * Delete a notification
     * 
     * @param int $id
     * @return Response
     */
    public function actionDelete($id)
    {
        $notification = $this->findModel($id);
        
        if ($notification->delete()) {
            Yii::$app->session->setFlash('success', 'Notification deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete notification.');
        }

        return $this->redirect(['index']);
    }

    

    /**
     * Finds the Notification model based on its primary key value.
     * If the model is not found or doesn't belong to current user, a 404 HTTP exception will be thrown.
     * 
     * @param int $id
     * @return Notification the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Notification::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id, // Security: only access own notifications
        ]);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested notification does not exist.');
    }
}