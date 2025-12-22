<?php

namespace app\controllers;

use app\models\Company;
use Yii;
use yii\web\Controller;
use app\components\AuditLogTrait;
/** @var \app\models\Users $user */
$user = Yii::$app->user->identity;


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

    /** @var \app\models\User|null $user */
    $user = Yii::$app->user->identity;

    // For non-superadmin users, ensure they only access their company data
    if ($user && !$user->isSuperAdmin()) {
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
    /** @var \app\models\User|null $user */
    $user = Yii::$app->user->identity;

    if (!$user) {
        return null;
    }

    if ($user->isSuperAdmin()) {
        // Super admin: get company from session, request, or user
        return Yii::$app->session->get('company_id')
            ?? Yii::$app->request->get('company_id')
            ?? $user->company_id;
    }

    // Regular user: use their company
    return Yii::$app->session->get('company_id') ?? $user->company_id ?? null;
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
    
    /** @var \app\models\User|null $user */
    $user = Yii::$app->user->identity;

    // Only filter by company for regular users
    if ($user && !$user->isSuperAdmin()) {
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
    /** @var \app\models\User|null $user */
    $user = Yii::$app->user->identity;

    if (!$user) {
        return false; // guest or invalid user
    }

    // Super admin can access any company
    if ($user->isSuperAdmin()) {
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
    /** @var \app\models\User|null $user */
    $user = Yii::$app->user->identity;

    if (!$user) {
        return null; // guest
    }

    if ($user->isSuperAdmin()) {
        return null; // Super admin doesn't have a fixed company
    }

    return Yii::$app->session->get('company_id');
}
   protected function getAccessibleCompanyIds($companyId)
{
    /** @var \app\models\User|null $user */
    $user = Yii::$app->user->identity;

    // Superadmin: sees ALL companies
    if ($user && $user->isSuperAdmin()) {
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
