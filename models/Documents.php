<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "documents".
 *
 * @property int $id
 * @property int|null $meeting_id
 * @property int|null $agenda_item_id
 * @property int|null $company_id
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
 * @property Companies $company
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
            [['meeting_id', 'agenda_item_id', 'company_id', 'file_size', 'uploaded_by'], 'integer'],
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
            'company_id' => 'Company/Branch',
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

    public function getCompany()
    {
        return $this->hasOne(Companies::class, ['id' => 'company_id']);
    }

    /**
     * Returns the full path on the server
     */
    public function getFullFilePath()
    {
        return Yii::getAlias('@webroot/uploads/documents/') . $this->file_path;
    }

    /**
     * Get the company name with hierarchy display
     */
    public function getCompanyDisplay()
    {
        if ($this->company) {
            return $this->company->getHierarchyDisplay();
        }
        return 'N/A';
    }
}