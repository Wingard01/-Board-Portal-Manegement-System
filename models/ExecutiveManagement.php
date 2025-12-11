<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class ExecutiveManagement extends ActiveRecord
{
    public static function tableName()
    {
        return 'executive_management';
    }

    public function behaviors()
{
    return [
        [
            'class' => TimestampBehavior::class,
            'value' => new \yii\db\Expression('NOW()'),
        ],
    ];
}


    public function rules()
    {
        return [
            [['user_id', 'role', 'start_date'], 'required'],

            [['user_id', 'department_id'], 'integer'],
            [['is_active'], 'boolean'],

            [['start_date', 'end_date'], 'safe'],

            [['role'], 'string', 'max' => 255],

            // Foreign key validations
            [['user_id'], 'exist', 'skipOnError' => true,
                'targetClass' => Users::class,
                'targetAttribute' => ['user_id' => 'id']
            ],
            [['department_id'], 'exist', 'skipOnError' => true,
                'targetClass' => Departments::class,
                'targetAttribute' => ['department_id' => 'id']
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Executive (User)',
            'role' => 'Role / Position',
            'department_id' => 'Department',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

     
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function getDepartment()
    {
        return $this->hasOne(Departments::class, ['id' => 'department_id']);
    }
}



