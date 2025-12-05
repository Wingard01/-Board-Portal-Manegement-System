<?php
// models/MeetingAttendance.php
namespace app\models;

use Yii;

/**
 * This is the model class for table "meeting_attendance".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int $user_id
 * @property bool $attended
 * @property string|null $notes
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Meetings $meeting
 * @property Users $user
 */
class MeetingAttendance extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'meeting_attendance';
    }

    public function rules()
    {
        return [
            [['meeting_id', 'user_id'], 'required'],
            [['meeting_id', 'user_id'], 'integer'],
            [['attended'], 'boolean'],
            [['notes'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['meeting_id', 'user_id'], 'unique', 'targetAttribute' => ['meeting_id', 'user_id']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting',
            'user_id' => 'User',
            'attended' => 'Attended',
            'notes' => 'Notes',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Save attendance for multiple users
     */
    public static function saveAttendance($meetingId, $attendedUserIds)
    {
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Delete existing attendance records for this meeting
            self::deleteAll(['meeting_id' => $meetingId]);
            
            // Save new attendance records
            foreach ($attendedUserIds as $userId) {
                $attendance = new self();
                $attendance->meeting_id = $meetingId;
                $attendance->user_id = $userId;
                $attendance->attended = true;
                $attendance->save();
            }
            
            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Get attendance statistics for a user
     */
    public static function getUserStats($userId, $companyId = null, $startDate = null, $endDate = null)
    {
        $query = self::find()
            ->alias('ma')
            ->select([
                'COUNT(DISTINCT ma.meeting_id) as total_meetings',
                'SUM(CASE WHEN ma.attended = true THEN 1 ELSE 0 END) as attended_meetings',
            ])
            ->innerJoinWith(['meeting m'])
            ->where(['ma.user_id' => $userId]);

        if ($companyId) {
            $query->andWhere(['m.company_id' => $companyId]);
        }

        if ($startDate) {
            $query->andWhere(['>=', 'm.meeting_date', $startDate]);
        }

        if ($endDate) {
            $query->andWhere(['<=', 'm.meeting_date', $endDate]);
        }

        return $query->asArray()->one();
    }
}