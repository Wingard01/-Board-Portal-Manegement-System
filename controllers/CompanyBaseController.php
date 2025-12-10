<?php

namespace app\controllers;

use app\models\Company;
use Yii;
use yii\web\Controller;

/**
 * CompanyBaseController
 * 
 * Base controller for all company-related controllers
 * Provides automatic company filtering for regular users
 * Super admin can see all data across all companies
 */
class CompanyBaseController extends Controller
{
    /**
     * @inheritdoc
     */
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // For non-superadmin users, ensure they only access their company data
        if (!Yii::$app->user->isGuest && !Yii::$app->user->identity->isSuperAdmin()) {
            $companyId = Yii::$app->session->get('company_id');
            
            // Automatically add company_id to all queries for regular users
            if ($companyId) {
                Yii::$app->user->setReturnUrl(['/' . $this->route, 'company_id' => $companyId]);
            }
        }

        return true;
    }

    /**
     * Get company-filtered query
     * Super admin sees everything, regular users see only their company
     * 
     * @param string $modelClass The model class name
     * @return \yii\db\ActiveQuery
     */
    protected function getCompanyQuery($modelClass)
    {
        $query = $modelClass::find();
        
        // Only filter by company for regular users
        if (!Yii::$app->user->isGuest && !Yii::$app->user->identity->isSuperAdmin()) {
            $companyId = Yii::$app->session->get('company_id');
            if ($companyId) {
                $query->andWhere(['company_id' => $companyId]);
            }
        }
        
        return $query;
    }

    /**
     * Check if user can access company data
     * 
     * @param int $companyId The company ID to check
     * @return bool
     */
    // protected function canAccessCompany($companyId)
    // {
    //     if (Yii::$app->user->isGuest) {
    //         return false;
    //     }
        
    //     // Super admin can access any company
    //     if (Yii::$app->user->identity->isSuperAdmin()) {
    //         return true;
    //     }
        
    //     // Regular users can only access their own company
    //     $userCompanyId = Yii::$app->session->get('company_id');
    //     return $userCompanyId == $companyId;
    // }

    protected function canAccessCompany($companyId)
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }
        
        // Super admin can access any company
        if (Yii::$app->user->identity->isSuperAdmin()) {
            return true;
        }
        
        // Regular users can access their company + its subsidiaries
        $userCompanyId = Yii::$app->session->get('company_id');
        $userCompany = \app\models\Company::findOne($userCompanyId);
    
        if (!$userCompany) {
            return false;
        }
    
        // IDs the user can access
        $accessibleIds = [$userCompany->id];
        
        foreach ($userCompany->subsidiaries as $child) {
            $accessibleIds[] = $child->id;
        }
    
        return in_array($companyId, $accessibleIds);
    }
    
    /**
     * Ensure user has access to the requested company data
     * Throws ForbiddenHttpException if access is denied
     * 
     * @param int $companyId The company ID to check
     * @throws \yii\web\ForbiddenHttpException
     */
    protected function checkCompanyAccess($companyId)
    {
        if (!$this->canAccessCompany($companyId)) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to access this company data.');
        }
    }

    /**
     * Get the current user's company ID
     * Returns null for super admin
     * 
     * @return int|null
     */
    protected function getUserCompanyId()
    {
        if (Yii::$app->user->isGuest) {
            return null;
        }
        
        if (Yii::$app->user->identity->isSuperAdmin()) {
            return null; // Super admin doesn't have a fixed company
        }
        
        return Yii::$app->session->get('company_id');
    }

    protected function getAccessibleCompanyIds($companyId)
{
    // Superadmin: sees ALL companies
    if (Yii::$app->user->identity->isSuperAdmin()) {
        return Company::find()->select('id')->column();
    }

    // Base company
    $ids = [$companyId];

    // Add child companies
    $childCompanies = Company::find()
        ->select('id')
        ->where(['parent_id' => $companyId])
        ->column();

    return array_merge($ids, $childCompanies);
}

}
