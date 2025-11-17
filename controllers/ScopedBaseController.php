<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use app\components\UserContextHelper;

/**
 * Base controller for all company-related modules
 * Handles context filtering for:
 * - Superadmin
 * - Company
 * - Branch (Company with parent_id)
 * - Group
 *
 * Automatically scopes queries, attributes, and access checks.
 */
class ScopedBaseController extends Controller
{
    /**
     * @var array Current user context: ['type' => string, 'id' => int, ...]
     */
    protected $context;

    /**
     * Initialize user context before any action.
     *
     * @param \yii\base\Action $action
     * @return bool
     * @throws ForbiddenHttpException
     */
    public function beforeAction($action)
    {
        $this->context = UserContextHelper::getCurrentContext();

        if (!$this->context) {
            throw new ForbiddenHttpException('Unable to determine user context.');
        }

        return parent::beforeAction($action);
    }

    /**
     * Returns a query scoped according to the user's context.
     *
     * @param string $modelClass ActiveRecord class name
     * @return \yii\db\ActiveQuery
     */
    protected function getScopedQuery($modelClass)
    {
        $query = $modelClass::find();

        switch ($this->context['type']) {
            case 'superadmin':
                // Superadmin sees everything; no filter
                break;

            case 'company':
            case 'branch':
                if ($modelClass::instance()->hasAttribute('company_id')) {
                    $query->andWhere(['company_id' => $this->context['id']]);
                }
                break;

            case 'group':
                if ($modelClass::instance()->hasAttribute('group_id')) {
                    $query->andWhere(['group_id' => $this->context['id']]);
                }
                break;

            default:
                // Unknown context; deny all
                $query->where('0=1');
        }

        return $query;
    }

    /**
     * Automatically assigns the correct company/group ID when creating a model.
     *
     * @param \yii\db\ActiveRecord $model
     */
    protected function applyScopedAttributes($model)
    {
        switch ($this->context['type']) {
            case 'company':
            case 'branch':
                if ($model->hasAttribute('company_id')) {
                    $model->company_id = $this->context['id'];
                }
                break;

            case 'group':
                if ($model->hasAttribute('group_id')) {
                    $model->group_id = $this->context['id'];
                }
                // Do NOT set company_id for group users
                break;
        }
    }

    /**
     * Checks whether the current user has access to a specific model.
     *
     * @param \yii\db\ActiveRecord $model
     * @return bool
     * @throws ForbiddenHttpException
     */
    protected function checkScopedAccess($model)
    {
        if ($this->context['type'] === 'superadmin') {
            return true;
        }

        if (in_array($this->context['type'], ['company', 'branch'])) {
            if ($model->company_id != $this->context['id']) {
                throw new ForbiddenHttpException('Access denied for this branch or company.');
            }
        }

        if ($this->context['type'] === 'group') {
            if ($model->group_id != $this->context['id']) {
                throw new ForbiddenHttpException('Access denied for this group.');
            }
        }

        return true;
    }
}
