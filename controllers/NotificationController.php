<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\models\Notification;
use app\components\NotificationService;

class NotificationController extends Controller
{
    /**
     * @inheritdoc
     */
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
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'mark-read' => ['POST'],
                    'mark-all-read' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Get notifications as JSON (for AJAX requests)
     */
    public function actionGetNotifications()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $notifications = NotificationService::getRecentNotifications(Yii::$app->user->id, 10);
        $unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);

        return [
            'success' => true,
            'unreadCount' => $unreadCount,
            'notifications' => array_map(function($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'link' => $notification->link,
                    'isRead' => (bool)$notification->is_read,
                    'timeAgo' => $notification->getTimeAgo(),
                    'iconClass' => $notification->getIconClass(),
                    'bgClass' => $notification->getBgClass(),
                ];
            }, $notifications),
        ];
    }

    /**
     * Mark a single notification as read
     */
    public function actionMarkRead($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $notification = Notification::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id
        ]);

        if ($notification) {
            $notification->markAsRead();
            
            // Return updated count
            $unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);
            
            return [
                'success' => true,
                'unreadCount' => $unreadCount
            ];
        }

        return ['success' => false, 'message' => 'Notification not found'];
    }

    /**
     * Mark all notifications as read
     */
    public function actionMarkAllRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $count = NotificationService::markAllAsRead(Yii::$app->user->id);
        
        return [
            'success' => true,
            'message' => "$count notifications marked as read"
        ];
    }

    /**
     * View all notifications page
     */
    public function actionIndex()
    {
        $notifications = Notification::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', [
            'notifications' => $notifications,
        ]);
    }
}