<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documents".
 *
 * @property int $id
 * @property int|null $meeting_id
 * @property int|null $agenda_item_id
 * @property string|null $document_type
 * @property string $file_name
 * @property string $file_path
 * @property string|null $file_type
 * @property int|null $file_size
 * @property int|null $uploaded_by
 * @property string $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Meetings $meeting
 * @property AgendaItems $agendaItem
 * @property Users $uploader
 */
class Documents extends \yii\db\ActiveRecord
{
    public $file; // For file uploads

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['meeting_id', 'agenda_item_id', 'file_size', 'uploaded_by'], 'integer'],
            [['file_name', 'file_path'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['document_type'], 'string', 'max' => 100],
            [['file_name'], 'string', 'max' => 255],
            [['file_path'], 'string', 'max' => 500],
            [['file_type'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 50],
            [['file'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf, doc, docx, xlsx, xls, jpg, png, jpeg'],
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
            'agenda_item_id' => 'Agenda Item',
            'document_type' => 'Document Type',
            'file_name' => 'File Name',
            'file_path' => 'File Path',
            'file_type' => 'File Type',
            'file_size' => 'File Size',
            'uploaded_by' => 'Uploaded By',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'file' => 'Upload File',
        ];
    }

    /**
     * Relations
     */
    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getAgendaItem()
    {
        return $this->hasOne(AgendaItems::class, ['id' => 'agenda_item_id']);
    }

    public function getUploader()
    {
        return $this->hasOne(Users::class, ['id' => 'uploaded_by']);
    }

    /**
     * Returns the full path on the server
     */
    public function getFullFilePath()
    {
        return Yii::getAlias('@webroot/uploads/documents/') . $this->file_path;
    }

    /**
     * Returns the web-accessible URL
     */
    public function getFileUrl()
    {
        return Yii::getAlias('@web/uploads/documents/') . $this->file_path;
    }

    /**
     * Before save event to set timestamps and uploader
     */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            $this->uploaded_by = Yii::$app->user->id;
            $this->created_at = date('Y-m-d H:i:s');
        }
        $this->updated_at = date('Y-m-d H:i:s');

        return true;
    }

    /**
     * Check if file exists on server
     */
    public function getFileExists()
    {
        return file_exists($this->getFullFilePath());
    }

    /**
     * Get file size in human-readable format
     */
    public function getFormattedFileSize()
    {
        return Yii::$app->formatter->asShortSize($this->file_size);
    }

    /**
     * Get icon class based on file type
     */
    public function getFileIcon()
    {
        $icons = [
            'pdf' => 'mdi-file-pdf',
            'doc' => 'mdi-file-word',
            'docx' => 'mdi-file-word',
            'xls' => 'mdi-file-excel',
            'xlsx' => 'mdi-file-excel',
            'jpg' => 'mdi-file-image',
            'jpeg' => 'mdi-file-image',
            'png' => 'mdi-file-image',
            'gif' => 'mdi-file-image',
        ];

        $extension = strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));
        return $icons[$extension] ?? 'mdi-file-document';
    }

    /**
     * Get badge color based on file type
     */
    public function getFileBadgeColor()
    {
        $colors = [
            'pdf' => 'danger',
            'doc' => 'primary',
            'docx' => 'primary',
            'xls' => 'success',
            'xlsx' => 'success',
            'jpg' => 'warning',
            'jpeg' => 'warning',
            'png' => 'warning',
            'gif' => 'warning',
        ];

        $extension = strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));
        return $colors[$extension] ?? 'secondary';
    }
}
