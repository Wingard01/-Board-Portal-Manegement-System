<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "document_audit_log".
 *
 * @property int $id
 * @property int $document_id
 * @property int $user_id
 * @property string $action
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $details
 * @property string|null $created_at
 *
 * @property Documents $document
 * @property Users $user
 */
class DocumentAuditLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'document_audit_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['document_id', 'user_id', 'action'], 'required'],
            [['document_id', 'user_id'], 'integer'],
            [['user_agent', 'details'], 'string'],
            [['created_at'], 'safe'],
            [['action'], 'string', 'max' => 100],
            [['ip_address'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'document_id' => 'Document',
            'user_id' => 'User',
            'action' => 'Action',
            'ip_address' => 'IP Address',
            'user_agent' => 'User Agent',
            'details' => 'Details',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Document]].
     */
    public function getDocument()
    {
        return $this->hasOne(Documents::class, ['id' => 'document_id']);
    }

    /**
     * Gets query for [[User]].
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Get action display name
     */
    public function getActionLabel()
    {
        $labels = [
            'created' => 'Created',
            'updated' => 'Updated',
            'viewed' => 'Viewed',
            'downloaded' => 'Downloaded',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'published' => 'Published',
            'archived' => 'Archived',
            'access_granted' => 'Access Granted',
            'access_revoked' => 'Access Revoked',
            'access_updated' => 'Access Updated',
        ];

        return $labels[$this->action] ?? $this->action;
    }

    /**
     * Get formatted details
     */
    public function getDetailsArray()
    {
        return $this->details ? json_decode($this->details, true) : [];
    }

    /**
     * Log action helper
     */
    public static function log($documentId, $action, $userId = null, $details = null)
    {
        if ($userId === null) {
            $userId = Yii::$app->user->id ?? 0;
        }

        $log = new self();
        $log->document_id = $documentId;
        $log->user_id = $userId;
        $log->action = $action;
        $log->details = $details ? json_encode($details) : null;
        $log->ip_address = Yii::$app->request->userIP ?? null;
        $log->user_agent = Yii::$app->request->userAgent ?? null;
        $log->created_at = date('Y-m-d H:i:s');

        return $log->save(false);
    }

    /**
     * Get logs by document
     */
    public static function getDocumentLogs($documentId, $limit = 50)
    {
        return self::find()
            ->where(['document_id' => $documentId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Get logs by user
     */
    public static function getUserLogs($userId, $limit = 50)
    {
        return self::find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Get activity report
     */
    public static function getActivityReport($documentId, $startDate = null, $endDate = null)
    {
        $query = self::find()->where(['document_id' => $documentId]);

        if ($startDate) {
            $query->andWhere(['>=', 'created_at', $startDate]);
        }

        if ($endDate) {
            $query->andWhere(['<=', 'created_at', $endDate]);
        }

        return [
            'total_views' => $query->where(['action' => 'viewed'])->count(),
            'total_downloads' => $query->where(['action' => 'downloaded'])->count(),
            'total_updates' => $query->where(['action' => 'updated'])->count(),
            'unique_viewers' => $query->where(['action' => 'viewed'])->select('user_id')->distinct()->count(),
            'recent_activity' => $query->orderBy(['created_at' => SORT_DESC])->limit(10)->all(),
        ];
    }

    /**
     * Before save
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->created_at)) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            return true;
        }
        return false;
    }
}