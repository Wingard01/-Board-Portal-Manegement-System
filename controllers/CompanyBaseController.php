<?php

namespace app\controllers;

use app\models\Company;
use Yii;
use yii\web\Controller;
use app\components\AuditLogTrait;

/**
 * CompanyBaseController
 * 
 * Base controller for all company-related controllers
 * Provides automatic company filtering for regular users
 * Super admin can see all data across all companies
 */
class CompanyBaseController extends Controller
{
    use AuditLogTrait;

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
     * Override the logAction method from trait to use company-specific logic
     */
    protected function logAction($action, $entityType, $entityId = null, $entityName = null, 
                                $oldValue = null, $newValue = null, $changes = null, 
                                $status = \app\models\AuditLog::STATUS_SUCCESS, $errorMessage = null)
    {
        if (!class_exists('app\models\AuditLog')) {
            Yii::warning('AuditLog model not found');
            return false;
        }
        
        $user = Yii::$app->user->identity;
        if (!$user) {
            Yii::warning('No user found for audit logging');
            return false;
        }
        
        // Use company-specific logic from CompanyBaseController
        $companyId = $this->getAuditLogCompanyId();
        
        if (!$companyId) {
            Yii::warning('No company ID found for audit logging - user: ' . $user->id);
            return false;
        }
        
        // Pass companyId to the AuditLog::log method
        return \app\models\AuditLog::logWithCompany($action, $entityType, $entityId, $entityName, 
                                                   $oldValue, $newValue, $changes, $status, 
                                                   $errorMessage, $companyId);
    }
    
    /**
     * Get company ID for audit logging
     * Super admin uses the company from the entity being logged
     * Regular users use their company ID
     */
    protected function getAuditLogCompanyId()
    {
        $user = Yii::$app->user->identity;
        
        if ($user->isSuperAdmin()) {
            // Super admin: Get company ID from session or request
            $companyId = Yii::$app->session->get('company_id');
            
            // If no session company, try to get from request
            if (!$companyId && Yii::$app->request->get('company_id')) {
                $companyId = Yii::$app->request->get('company_id');
            }
            
            // If still no company, use user's company (if any)
            if (!$companyId && $user->company_id) {
                $companyId = $user->company_id;
            }
            
            return $companyId;
        } else {
            // Regular user: Use their company
            return Yii::$app->session->get('company_id') ?? $user->company_id ?? null;
        }
    }
    
    /**
     * Enhanced logging for company-specific operations
     */
    protected function logCompanyAction($action, $entityType, $entityId = null, $entityName = null, 
                                      $companyId = null, $oldValue = null, $newValue = null, 
                                      $changes = null, $status = \app\models\AuditLog::STATUS_SUCCESS, 
                                      $errorMessage = null)
    {
        // If company ID is provided, use it; otherwise use default logic
        if ($companyId) {
            $user = Yii::$app->user->identity;
            if (!$user || !class_exists('app\models\AuditLog')) {
                return false;
            }
            
            return \app\models\AuditLog::logWithCompany($action, $entityType, $entityId, $entityName,
                                                       $oldValue, $newValue, $changes, $status,
                                                       $errorMessage, $companyId);
        }
        
        // Use the standard logAction with default company detection
        return $this->logAction($action, $entityType, $entityId, $entityName, 
                               $oldValue, $newValue, $changes, $status, $errorMessage);
    }
    
    /**
     * Log CRUD operation with company validation
     */
    protected function logCompanyCrudOperation($action, $model, $oldAttributes = null, $changes = null)
    {
        // Ensure the model belongs to an accessible company
        if (isset($model->company_id)) {
            $this->checkCompanyAccess($model->company_id);
        }
        
        return $this->logCrudOperation($action, $model, $oldAttributes, $changes);
    }
    
    /**
     * Log view action with company check
     */
    protected function logCompanyViewAction($model)
    {
        if (isset($model->company_id)) {
            $this->checkCompanyAccess($model->company_id);
        }
        
        $entityType = $this->getEntityTypeFromModel($model);
        $entityName = $this->getEntityName($model);
        
        return $this->logViewAction($entityType, $model->id, $entityName);
    }
    
    /**
     * Log download action with company check
     */
    protected function logCompanyDownloadAction($model)
    {
        if (isset($model->company_id)) {
            $this->checkCompanyAccess($model->company_id);
        }
        
        $entityType = $this->getEntityTypeFromModel($model);
        $entityName = $this->getEntityName($model);
        
        return $this->logDownloadAction($entityType, $model->id, $entityName);
    }
    
    /**
     * Get entity type from model (compatible with AuditLogTrait)
     */
    protected function getEntityTypeFromModel($model)
    {
        $map = [
            'app\models\User' => \app\models\AuditLog::ENTITY_USER,
            'app\models\Document' => \app\models\AuditLog::ENTITY_DOCUMENT,
            'app\models\Meeting' => \app\models\AuditLog::ENTITY_MEETING,
            'app\models\Board' => \app\models\AuditLog::ENTITY_BOARD,
            'app\models\Company' => \app\models\AuditLog::ENTITY_COMPANY,
            'app\models\Committee' => \app\models\AuditLog::ENTITY_COMMITTEE,
            'app\models\ActionItem' => \app\models\AuditLog::ENTITY_ACTION_ITEM,
            'app\models\Report' => \app\models\AuditLog::ENTITY_REPORT,
            'app\models\Resolution' => \app\models\AuditLog::ENTITY_RESOLUTION,
            'app\models\Department' => \app\models\AuditLog::ENTITY_DEPARTMENT,
        ];
        
        $className = get_class($model);
        return $map[$className] ?? strtolower((new \ReflectionClass($model))->getShortName());
    }
    
    /**
     * Get entity name from model (compatible with AuditLogTrait)
     */
    protected function getEntityName($model)
    {
        $nameFields = ['name', 'title', 'username', 'email', 'subject', 'filename'];
        
        foreach ($nameFields as $field) {
            if (isset($model->{$field}) && !empty($model->{$field})) {
                return $model->{$field};
            }
        }
        
        $className = (new \ReflectionClass($model))->getShortName();
        return $className . ' #' . ($model->id ?? 'new');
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
     */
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
