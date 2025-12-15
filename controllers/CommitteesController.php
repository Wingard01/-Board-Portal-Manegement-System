<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\helpers\ArrayHelper;

use app\models\Committees;
use app\models\Boards;
use app\models\Company;

class CommitteesController extends CompanyBaseController
{
    /**
     * LIST COMMITTEES (Parent sees child committees)
     */
    public function actionIndex($board_id)
    {
        // 1. Load the board
        $board = Boards::findOne($board_id);
        if (!$board) {
            throw new NotFoundHttpException('Board not found.');
        }
    
        // 2. Query committees under this board only
        $query = Committees::find()
            ->where(['board_id' => $board_id])
            ->orderBy(['id' => SORT_DESC]);
    
        // 3. Data provider
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);
    
        // 4. Render
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'board' => $board,
        ]);
    }
    

    /**
     * VIEW COMMITTEE
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You are not allowed to view this committee.');
        }

        return $this->render('view', ['model' => $model]);
    }

    /**
     * CREATE COMMITTEE (Only boards in accessible companies)
     */
    public function actionCreate($board_id = null, $next = null)
    {
        $model = new Committees();
        
        // Get current session company
        $sessionCompanyId = Yii::$app->session->get('company_id');
        
        // Get all accessible company IDs (parent + self + children)
        $accessibleCompanyIds = $this->getAccessibleCompanyIds($sessionCompanyId);
        
        // If board_id is provided, get the board and set company_id from it
        if ($board_id) {
            $board = Boards::findOne($board_id);
            if ($board) {
                $model->board_id = $board_id;
                $model->company_id = $board->company_id;
            } else {
                // If board not found, use session company
                $model->company_id = $sessionCompanyId;
            }
        } else {
            // No board_id provided, use session company
            $model->company_id = $sessionCompanyId;
        }
        
        // Boards dropdown - filtered by accessible companies
        $boards = Boards::find()
            ->where(['company_id' => $accessibleCompanyIds])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        // Company dropdown (parent + self + children)
        $companyList = Company::find()
            ->where(['id' => $accessibleCompanyIds])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        // Handle POST request
        if ($model->load(Yii::$app->request->post())) {
            // If company_id changed in form, filter boards for that company
            $postCompanyId = $model->company_id;
            if ($postCompanyId && $postCompanyId != $model->company_id) {
                // Update boards dropdown for selected company
                $boards = Boards::find()
                    ->where(['company_id' => $postCompanyId])
                    ->select(['name', 'id'])
                    ->indexBy('id')
                    ->column();
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Committee created successfully.');
                
                // ALWAYS redirect to add committee members after creating a committee
                // Pass along the $next parameter if it exists
                return $this->redirect([
                    'committee-members/add',
                    'committee_id' => $model->id,
                    'next' => $next  // PASS THE NEXT PARAMETER!
                ]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'boards' => $boards,
            'companyList' => $companyList,
            'next' => $next,
        ]);
    }

    /**
 * CREATE COMMITTEE - Ad version (redirects to index after creation)
 * Similar to actionCreate but redirects to committees index instead of committee-members
 */
public function actionAd($board_id = null)
{
    $model = new Committees();
    
    // Get current session company
    $sessionCompanyId = Yii::$app->session->get('company_id');
    
    // Get all accessible company IDs (parent + self + children)
    $accessibleCompanyIds = $this->getAccessibleCompanyIds($sessionCompanyId);
    
    // If board_id is provided, get the board and set company_id from it
    if ($board_id) {
        $board = Boards::findOne($board_id);
        if ($board) {
            $model->board_id = $board_id;
            $model->company_id = $board->company_id;
        } else {
            // If board not found, use session company
            $model->company_id = $sessionCompanyId;
        }
    } else {
        // No board_id provided, use session company
        $model->company_id = $sessionCompanyId;
    }
    
    // Boards dropdown - filtered by accessible companies
    $boards = Boards::find()
        ->where(['company_id' => $accessibleCompanyIds])
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();

    // Company dropdown (parent + self + children)
    $companyList = Company::find()
        ->where(['id' => $accessibleCompanyIds])
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();

    // Handle POST request
    if ($model->load(Yii::$app->request->post())) {
        // If company_id changed in form, filter boards for that company
        $postCompanyId = $model->company_id;
        if ($postCompanyId && $postCompanyId != $model->company_id) {
            // Update boards dropdown for selected company
            $boards = Boards::find()
                ->where(['company_id' => $postCompanyId])
                ->select(['name', 'id'])
                ->indexBy('id')
                ->column();
        }
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Committee created successfully.');
            
            // REDIRECT TO COMMITTEES INDEX (not committee-members)
            return $this->redirect(['index', 'board_id' => $model->board_id]);
        }
    }

    return $this->render('ad', [
        'model' => $model,
        'boards' => $boards,
        'companyList' => $companyList,
    ]);
}

    /**
     * UPDATE COMMITTEE (Only accessible boards)
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You cannot edit this committee.');
        }

        // Boards to select from (in tree)
        $boards = Boards::find()
            ->where(['company_id' => $companyIds])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        // Company dropdown
        $companyList = Company::find()
            ->where(['id' => $companyIds])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Committee updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'boards' => $boards,
            'companyList' => $companyList,
        ]);
    }


    // In CommitteesController.php, rename actionUpdate to actionEdit
/**
 * UPDATE/EDIT COMMITTEE (Only accessible boards)
 */
public function actionEdit($id)  // Changed from actionUpdate
{
    $model = $this->findModel($id);

    $companyId = Yii::$app->session->get('company_id');
    $companyIds = $this->getAccessibleCompanyIds($companyId);

    if (!in_array($model->board->company_id, $companyIds)) {
        throw new ForbiddenHttpException('You cannot edit this committee.');
    }

    // Boards to select from (in tree)
    $boards = Boards::find()
        ->where(['company_id' => $companyIds])
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();

    // Company dropdown
    $companyList = Company::find()
        ->where(['id' => $companyIds])
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Committee updated successfully.');
        return $this->redirect(['index', 'board_id' => $model->board_id]);
    }

    return $this->render('edit', [ 
        'model' => $model,
        'boards' => $boards,
        'companyList' => $companyList,
    ]);
}

    /**
     * DELETE COMMITTEE
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Store board_id before deletion (we'll need it for redirect)
        $boardId = $model->board_id;
    
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);
    
        if (!in_array($model->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You cannot delete this committee.');
        }
    
        $model->delete();
        Yii::$app->session->setFlash('success', 'Committee deleted successfully.');
        
        // Redirect to index WITH the board_id parameter
        return $this->redirect(['index', 'board_id' => $boardId]);
    }

    /**
     * FIND MODEL
     */
    protected function findModel($id)
    {
        if (($model = Committees::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee not found.');
    }

    /**
     * Get all accessible company IDs (self + children)
     */
    protected function getAccessibleCompanyIds($companyId)
    {
        $ids = [$companyId];
        $children = Company::find()->where(['parent_id' => $companyId])->select('id')->column();
        if ($children) {
            $ids = array_merge($ids, $children);
        }
        return $ids;
    }

    /**
 * Get boards by company (AJAX)
 */
/**
 * Get boards by company (AJAX)
 */
public function actionGetBoardsByCompany($company_id = null)
{
    if (!$company_id) {
        return '<option value="">Select Board</option>';
    }
    
    // Validate that user has access to this company
    $sessionCompanyId = Yii::$app->session->get('company_id');
    $accessibleCompanyIds = $this->getAccessibleCompanyIds($sessionCompanyId);
    
    if (!in_array($company_id, $accessibleCompanyIds)) {
        return '<option value="">Access denied</option>';
    }
    
    $boards = Boards::find()
        ->where(['company_id' => $company_id])
        ->select(['name', 'id'])
        ->orderBy(['name' => SORT_ASC])
        ->asArray()
        ->all();
    
    $html = '<option value="">Select Board</option>';
    foreach ($boards as $board) {
        $html .= '<option value="' . $board['id'] . '">' . Html::encode($board['name']) . '</option>';
    }
    
    return $html;
}

/**
 * Get company ID for a board (AJAX)
 */
public function actionGetBoardCompany($board_id)
{
    $board = Boards::findOne($board_id);
    if ($board) {
        // Validate access
        $sessionCompanyId = Yii::$app->session->get('company_id');
        $accessibleCompanyIds = $this->getAccessibleCompanyIds($sessionCompanyId);
        
        if (in_array($board->company_id, $accessibleCompanyIds)) {
            return $board->company_id;
        }
    }
    return '';
}

}