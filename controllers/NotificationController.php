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

/**
 * NotificationController handles user notifications
 */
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
                        'roles' => ['@'], // Only authenticated users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'mark-read' => ['POST'],
                    'mark-unread' => ['POST'],
                    'mark-all-read' => ['POST'],
                    'delete' => ['POST'],
                    'delete-all-read' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Display all notifications for the current user
     */
    public function actionIndex()
    {
        $query = Notification::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['is_read' => SORT_ASC, 'created_at' => SORT_DESC]); // Unread first

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'unreadCount' => $unreadCount,
        ]);
    }

    /**
     * Get notifications as JSON (for AJAX/dropdown requests)
     * 
     * @return array
     */
    public function actionGetNotifications()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $limit = Yii::$app->request->get('limit', 10);
            $onlyUnread = Yii::$app->request->get('unread', false);

            $query = Notification::find()
                ->where(['user_id' => Yii::$app->user->id]);

            if ($onlyUnread) {
                $query->andWhere(['is_read' => false]);
            }

            $notifications = $query
                ->orderBy(['created_at' => SORT_DESC])
                ->limit($limit)
                ->all();

            $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);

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
                        'createdAt' => $notification->created_at,
                        'timeAgo' => $notification->getTimeAgo(),
                        'icon' => $notification->getIcon(),
                        'iconClass' => $notification->getIconClass(),
                        'bgClass' => $notification->getBgClass(),
                    ];
                }, $notifications),
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching notifications: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to fetch notifications',
            ];
        }
    }

    /**
     * Get unread count only (lightweight endpoint)
     * 
     * @return array
     */
    public function actionGetUnreadCount()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);
            
            return [
                'success' => true,
                'unreadCount' => $unreadCount,
            ];
        } catch (\Exception $e) {
            Yii::error("Error getting unread count: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'unreadCount' => 0,
            ];
        }
    }

    /**
     * Mark a single notification as read
     * 
     * @param int $id
     * @return array
     */
    public function actionMarkRead($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $notification = Notification::findOne([
                'id' => $id,
                'user_id' => Yii::$app->user->id, // Security: ensure user owns this notification
            ]);

            if (!$notification) {
                return [
                    'success' => false,
                    'message' => 'Notification not found',
                ];
            }

            if ($notification->markAsRead()) {
                $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);
                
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
        } catch (\Exception $e) {
            Yii::error("Error marking notification as read: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'An error occurred',
            ];
        }
    }

    /**
     * Mark a single notification as unread
     * 
     * @param int $id
     * @return array
     */
    public function actionMarkUnread($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $notification = Notification::findOne([
                'id' => $id,
                'user_id' => Yii::$app->user->id,
            ]);

            if (!$notification) {
                return [
                    'success' => false,
                    'message' => 'Notification not found',
                ];
            }

            if ($notification->markAsUnread()) {
                $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);
                
                return [
                    'success' => true,
                    'message' => 'Notification marked as unread',
                    'unreadCount' => $unreadCount,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to mark notification as unread',
            ];
        } catch (\Exception $e) {
            Yii::error("Error marking notification as unread: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'An error occurred',
            ];
        }
    }

    /**
     * Mark all notifications as read for current user
     * 
     * @return array
     */
    public function actionMarkAllRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $count = Notification::markAllAsReadForUser(Yii::$app->user->id);
            
            return [
                'success' => true,
                'message' => $count > 0 
                    ? "$count notification" . ($count > 1 ? 's' : '') . " marked as read"
                    : "No unread notifications",
                'count' => $count,
            ];
        } catch (\Exception $e) {
            Yii::error("Error marking all as read: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to mark all as read',
            ];
        }
    }

    /**
     * Delete a single notification
     * 
     * @param int $id
     * @return array|Response
     */
    public function actionDelete($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $notification = Notification::findOne([
                'id' => $id,
                'user_id' => Yii::$app->user->id,
            ]);

            if (!$notification) {
                return [
                    'success' => false,
                    'message' => 'Notification not found',
                ];
            }

            if ($notification->delete()) {
                $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);
                
                return [
                    'success' => true,
                    'message' => 'Notification deleted',
                    'unreadCount' => $unreadCount,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to delete notification',
            ];
        } catch (\Exception $e) {
            Yii::error("Error deleting notification: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'An error occurred',
            ];
        }
    }

    /**
     * Delete all read notifications for current user
     * 
     * @return array
     */
    public function actionDeleteAllRead()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $count = Notification::deleteAll([
                'user_id' => Yii::$app->user->id,
                'is_read' => true,
            ]);

            return [
                'success' => true,
                'message' => $count > 0
                    ? "$count notification" . ($count > 1 ? 's' : '') . " deleted"
                    : "No read notifications to delete",
                'count' => $count,
            ];
        } catch (\Exception $e) {
            Yii::error("Error deleting read notifications: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to delete notifications',
            ];
        }
    }

    /**
     * View a specific notification and redirect to its link
     * 
     * @param int $id
     * @return Response
     */
    public function actionView($id)
    {
        try {
            $notification = Notification::findOne([
                'id' => $id,
                'user_id' => Yii::$app->user->id,
            ]);

            if (!$notification) {
                throw new NotFoundHttpException('Notification not found');
            }

            // Mark as read
            $notification->markAsRead();

            // Redirect to the notification's link if it exists
            if ($notification->link) {
                return $this->redirect($notification->link);
            }

            // Otherwise go back to notifications list
            Yii::$app->session->setFlash('info', 'This notification has no associated link.');
            return $this->redirect(['index']);

        } catch (NotFoundHttpException $e) {
            Yii::$app->session->setFlash('error', 'Notification not found.');
            return $this->redirect(['index']);
        }
    }

    /**
     * Filter notifications by type
     * 
     * @param string $type
     * @return string
     */
    public function actionByType($type)
    {
        $query = Notification::find()
            ->where([
                'user_id' => Yii::$app->user->id,
                'type' => $type,
            ])
            ->orderBy(['is_read' => SORT_ASC, 'created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'unreadCount' => $unreadCount,
            'filterType' => $type,
        ]);
    }

    /**
     * Show only unread notifications
     * 
     * @return string
     */
    public function actionUnread()
    {
        $query = Notification::find()
            ->where([
                'user_id' => Yii::$app->user->id,
                'is_read' => false,
            ])
            ->orderBy(['created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $unreadCount = Notification::getUnreadCount(Yii::$app->user->id);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'unreadCount' => $unreadCount,
            'showUnreadOnly' => true,
        ]);
    }
}