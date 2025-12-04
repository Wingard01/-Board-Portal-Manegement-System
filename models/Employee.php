<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "employee".
 *
 * @property int $id
 * @property string $firstname
 * @property string $lastname
 * @property string $name
 * @property string $email
 * @property string $department
 * @property string $position
 * @property int $company_id
 * @property string $created_at
 * @property string $updated_at
 */
class Employee extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'employee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['firstname', 'lastname', 'email', 'department', 'position', 'company_id'], 'required'],
            [['company_id'], 'integer'],
            [['firstname', 'lastname', 'department', 'position'], 'string', 'max' => 100],
            [['email'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'firstname' => 'First Name',
            'lastname' => 'Last Name',
            'name' => 'Full Name',
            'email' => 'Email',
            'department' => 'Department',
            'position' => 'Position',
            'company_id' => 'Company',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Returns a list of employees for a given company, suitable for dropdowns.
     * Example format: [employee_id => 'Full Name (Department)']
     */
    public static function getEmployeesList($companyId)
    {
        $employees = self::find()
            ->where(['company_id' => $companyId])
            ->orderBy(['firstname' => SORT_ASC, 'lastname' => SORT_ASC])
            ->all();

        $list = [];
        foreach ($employees as $employee) {
            $list[$employee->id] = $employee->name . ' (' . $employee->department . ')';
        }

        return $list;
    }
}
