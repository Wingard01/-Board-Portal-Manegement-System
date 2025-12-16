<?php
namespace app\models;

use Yii;

/**
 * DocumentAccess Model
 * Used when visibility = 'specific_users'
 */
class DocumentAccess extends \yii\db\ActiveRecord
{
    const ACCESS_VIEW = 'view';
    const ACCESS_EDIT = 'edit';
    const ACCESS_DOWNLOAD = 'download';

    public static function tableName()
    {
        return 'document_access';
    }

    public function rules()
    {
        return [
            [['document_id', 'user_id'], 'required'],
            [['document_id', 'user_id', 'granted_by'], 'integer'],
            [['granted_at'], 'safe'],
            [['access_type'], 'string', 'max' => 50],
            [['access_type'], 'in', 'range' => [self::ACCESS_VIEW, self::ACCESS_EDIT, self::ACCESS_DOWNLOAD]],
            [['access_type'], 'default', 'value' => self::ACCESS_VIEW],
            [['document_id', 'user_id'], 'unique', 'targetAttribute' => ['document_id', 'user_id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'document_id' => 'Document',
            'user_id' => 'User',
            'granted_by' => 'Granted By',
            'granted_at' => 'Granted At',
            'access_type' => 'Access Type',
        ];
    }

    // Relations
    public function getDocument()
    {
        return $this->hasOne(Documents::class, ['id' => 'document_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function getGrantedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'granted_by']);
    }

    /**
     * Grant access to user
     */
    public static function grantAccess($documentId, $userId, $accessType = self::ACCESS_VIEW, $grantedBy = null)
    {
        if ($grantedBy === null) {
            $grantedBy = Yii::$app->user->id;
        }

        $access = self::find()
            ->where(['document_id' => $documentId, 'user_id' => $userId])
            ->one();

        if (!$access) {
            $access = new self();
            $access->document_id = $documentId;
            $access->user_id = $userId;
        }

        $access->access_type = $accessType;
        $access->granted_by = $grantedBy;
        $access->granted_at = date('Y-m-d H:i:s');

        return $access->save();
    }

    /**
     * Revoke access from user
     */
    public static function revokeAccess($documentId, $userId)
    {
        return self::deleteAll(['document_id' => $documentId, 'user_id' => $userId]);
    }

    /**
     * Check if user has access
     */
    public static function hasAccess($documentId, $userId)
    {
        return self::find()
            ->where(['document_id' => $documentId, 'user_id' => $userId])
            ->exists();
    }

    /**
     * Get all users with access to document
     */
    public static function getDocumentUsers($documentId)
    {
        return Users::find()
            ->innerJoin('document_access', 'document_access.user_id = users.id')
            ->where(['document_access.document_id' => $documentId])
            ->all();
    }
}

/**
 * DocumentAuditLog Model
 * Tracks all document actions
 */
class DocumentAuditLog extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'document_audit_log';
    }

    public function rules()
    {
        return [
            [['document_id', 'user_id', 'action'], 'required'],
            [['document_id', 'user_id'], 'integer'],
            [['action'], 'string', 'max' => 100],
            [['ip_address'], 'string', 'max' => 45],
            [['user_agent', 'details'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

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

    // Relations
    public function getDocument()
    {
        return $this->hasOne(Documents::class, ['id' => 'document_id']);
    }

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
}