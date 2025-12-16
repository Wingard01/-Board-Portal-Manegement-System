<?php

namespace app\components;

use Yii;
use app\models\AuditLog;

/**
 * AuditLogTrait - Add this trait to any controller that needs audit logging
 */
trait AuditLogTrait
{
    /**
     * Log an action to audit log
     */
    protected function logAction($action, $entityType, $entityId = null, $entityName = null, 
                                $oldValue = null, $newValue = null, $changes = null, 
                                $status = AuditLog::STATUS_SUCCESS, $errorMessage = null)
    {
        if (!class_exists('app\models\AuditLog')) {
            return false;
        }
        
        $user = Yii::$app->user->identity;
        if (!$user) {
            return false;
        }
        
        // Get company ID from session or user
        $companyId = Yii::$app->session->get('company_id') ?? $user->company_id ?? null;
        
        if (!$companyId) {
            return false;
        }
        
        return AuditLog::log($action, $entityType, $entityId, $entityName, $oldValue, 
                           $newValue, $changes, $status, $errorMessage);
    }
    
    /**
     * Log CRUD operations automatically
     */
    protected function logCrudOperation($action, $model, $oldAttributes = null, $changes = null)
    {
        // Map model class to entity type
        $entityMap = [
            'app\models\User' => AuditLog::ENTITY_USER,
            'app\models\Document' => AuditLog::ENTITY_DOCUMENT,
            'app\models\Meeting' => AuditLog::ENTITY_MEETING,
            'app\models\Board' => AuditLog::ENTITY_BOARD,
            'app\models\Company' => AuditLog::ENTITY_COMPANY,
            'app\models\Committee' => AuditLog::ENTITY_COMMITTEE,
            'app\models\ActionItem' => AuditLog::ENTITY_ACTION_ITEM,
            'app\models\Report' => AuditLog::ENTITY_REPORT,
            'app\models\Resolution' => AuditLog::ENTITY_RESOLUTION,
            'app\models\Department' => AuditLog::ENTITY_DEPARTMENT,
        ];
        
        $className = get_class($model);
        $entityType = $entityMap[$className] ?? strtolower((new \ReflectionClass($model))->getShortName());
        
        // Get entity name from model
        $entityName = $this->getEntityName($model);
        
        // Prepare values for logging
        $oldValue = $oldAttributes ? json_encode($oldAttributes) : null;
        $newValue = json_encode($model->attributes);
        
        return $this->logAction($action, $entityType, $model->id, $entityName, 
                               $oldValue, $newValue, $changes);
    }
    
    /**
     * Get entity name from model
     */
    private function getEntityName($model)
    {
        // Try common name attributes
        $nameFields = ['name', 'title', 'username', 'email', 'subject', 'filename'];
        
        foreach ($nameFields as $field) {
            if (isset($model->{$field}) && !empty($model->{$field})) {
                return $model->{$field};
            }
        }
        
        // Fallback to class name + ID
        $className = (new \ReflectionClass($model))->getShortName();
        return $className . ' #' . ($model->id ?? 'new');
    }
    
    /**
     * Log before action (for downloads, views, etc.)
     */
    protected function logViewAction($entityType, $entityId = null, $entityName = null)
    {
        return $this->logAction(AuditLog::ACTION_VIEW, $entityType, $entityId, $entityName);
    }
    
    /**
     * Log download action
     */
    protected function logDownloadAction($entityType, $entityId = null, $entityName = null)
    {
        return $this->logAction(AuditLog::ACTION_DOWNLOAD, $entityType, $entityId, $entityName);
    }
    
    /**
     * Log export action
     */
    protected function logExportAction($entityType, $entityId = null, $entityName = null)
    {
        return $this->logAction(AuditLog::ACTION_EXPORT, $entityType, $entityId, $entityName);
    }
    
    /**
     * Log failed action
     */
    protected function logFailedAction($action, $entityType, $entityId = null, $entityName = null, $errorMessage)
    {
        return $this->logAction($action, $entityType, $entityId, $entityName, 
                               null, null, null, AuditLog::STATUS_FAILED, $errorMessage);
    }
}