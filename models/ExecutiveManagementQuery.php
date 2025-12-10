<?php
namespace app\models;
use yii\db\ActiveQuery;

class ExecutiveManagementQuery extends ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['executive_management.is_active' => true]);
    }

    public function forCompany($companyId)
    {
        return $this->andWhere(['executive_management.company_id' => $companyId]);
    }

    public function byPosition($position)
    {
        return $this->andWhere(['executive_management.position' => $position]);
    }

    public function ceo()
    {
        return $this->andWhere(['executive_management.position' => ExecutiveManagement::POSITION_CEO]);
    }

    public function withRelations()
    {
        return $this->with([
            'user',
            'company',
            'reportsToUser',
            'reportsToBoard',
            'departments',  // Changed from 'department' to 'departments'
            'directReports.user'
        ]);
    }
}