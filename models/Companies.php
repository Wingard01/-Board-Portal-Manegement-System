<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "companies".
 *
 * @property int $id
 * @property string $name
 * @property string|null $registration_number
 * @property string|null $tax_id
 * @property string|null $industry
 * @property string|null $headquarters
 * @property string|null $contact_phone
 * @property string|null $contact_email
 * @property string|null $website
 * @property string|null $logo
 * @property string|null $description
 * @property int|null $size
 * @property string|null $incorporation_date
 * @property string|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Boards[] $boards
 * @property Users $createdBy
 * @property Departments[] $departments
 * @property Users $updatedBy
 */
class Companies extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'companies';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['registration_number', 'tax_id', 'industry', 'headquarters', 'contact_phone', 'contact_email', 'website', 'logo', 'description', 'size', 'incorporation_date', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'Active'],
            [['name'], 'required'],
            [['description'], 'string'],
            [['size', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['size', 'created_by', 'updated_by'], 'integer'],
            [['incorporation_date', 'created_at', 'updated_at'], 'safe'],
            [['name', 'industry', 'contact_email', 'website'], 'string', 'max' => 100],
            [['registration_number', 'tax_id', 'contact_phone'], 'string', 'max' => 50],
            [['headquarters', 'logo'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['name'], 'unique'],
            [['registration_number'], 'unique'],
            [['tax_id'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'registration_number' => 'Registration Number',
            'tax_id' => 'Tax ID',
            'industry' => 'Industry',
            'headquarters' => 'Headquarters',
            'contact_phone' => 'Contact Phone',
            'contact_email' => 'Contact Email',
            'website' => 'Website',
            'logo' => 'Logo',
            'description' => 'Description',
            'size' => 'Size',
            'incorporation_date' => 'Incorporation Date',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Boards]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBoards()
    {
        return $this->hasMany(Boards::class, ['company_id' => 'id']);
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
     * Gets query for [[Departments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartments()
    {
        return $this->hasMany(Departments::class, ['company_id' => 'id']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

}
