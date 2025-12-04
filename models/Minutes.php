<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

class Minutes extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $documentFile;

    public static function tableName()
    {
        return 'minutes';
    }

    public function rules()
    {
        return [
            [['meeting_id', 'content'], 'required'],
            [['meeting_id', 'created_by', 'approved_by'], 'integer'],
            [['content'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['file_path'], 'string', 'max' => 255],
            [['documentFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'doc', 'docx', 'txt']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
        ];
    }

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

    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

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
            $fileName = 'minutes_' . time() . '.' . $this->documentFile->extension;
            $uploadPath = Yii::getAlias('@webroot/uploads/minutes/');

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $this->documentFile->saveAs($uploadPath . $fileName);
            $this->file_path = 'uploads/minutes/' . $fileName;
        }
    }
}
