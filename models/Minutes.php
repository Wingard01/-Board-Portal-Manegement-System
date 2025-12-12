<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;
use yii\db\Expression;

/**
 * This is the model class for table "minutes".
 *
 * @property int $id
 * @property int $meeting_id
 * @property string $content
 * @property string|null $status
 * @property string|null $file_path
 * @property int|null $created_by
 * @property int|null $approved_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Meetings $meeting
 * @property Users $createdBy
 * @property Users $approvedBy
 */
class Minutes extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $documentFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'minutes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['meeting_id', 'content'], 'required'],
            [['meeting_id', 'created_by', 'approved_by'], 'integer'],
            [['content'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['file_path'], 'string', 'max' => 255],
            [['documentFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'doc', 'docx', 'txt'], 'maxSize' => 1024 * 1024 * 10], // 10MB
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['approved_by' => 'id']],
            ['meeting_id', 'unique', 'targetAttribute' => ['meeting_id'],
         'message' => 'Minutes for this meeting already exist.']
    
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting',
            'content' => 'Content',
            'status' => 'Status',
            'file_path' => 'Document File',
            'created_by' => 'Created By',
            'approved_by' => 'Approved By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Meeting]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[ApprovedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'approved_by']);
    }

    /**
     * Handle file upload and save the path.
     */
    public function uploadDocument()
    {
        if ($this->documentFile) {
            $uploadPath = 'uploads/minutes/' . date('Y/m');
            $fullPath = Yii::getAlias('@webroot/' . $uploadPath);
            
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0775, true);
            }
            
            $fileName = time() . '_' . $this->documentFile->baseName . '.' . $this->documentFile->extension;
            $filePath = $uploadPath . '/' . $fileName;
            
            if ($this->documentFile->saveAs($fullPath . '/' . $fileName)) {
                // Delete old file if exists
                if ($this->file_path && file_exists(Yii::getAlias('@webroot/' . $this->file_path))) {
                    unlink(Yii::getAlias('@webroot/' . $this->file_path));
                }
                $this->file_path = $filePath;
                return true;
            }
        }
        return false;
    }

    /**
     * Remove the associated file
     * @return bool
     */
    public function removeFile()
    {
        if ($this->file_path) {
            $filePath = Yii::getAlias('@webroot/' . $this->file_path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $this->file_path = null;
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                // New record - set created_by to current user and timestamps
                $this->created_by = Yii::$app->user->id;
                $this->created_at = new Expression('NOW()');
            }
            // Always update updated_at
            $this->updated_at = new Expression('NOW()');
            return true;
        }
        return false;
    }

    /**
     * Get company through meeting relationship
     * @return mixed
     */
    public function getCompany()
    {
        return $this->meeting ? $this->meeting->company : null;
    }
}