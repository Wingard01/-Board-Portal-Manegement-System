<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use app\models\Documents;
use app\models\DocumentsSearch;
use app\models\Meetings;
use app\models\AgendaItems;
use app\models\Company;
use app\models\Users;
use app\components\NotificationService;

class DocumentsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'archive' => ['POST'],
                    'publish' => ['POST'],
                    'approve' => ['POST'],
                    'reject' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Documents list
     */
    public function actionIndex()
    {
        $searchModel = new DocumentsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    /**
     * View single document
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Increment view count
        $model->incrementViewCount();

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Create a document
     */
    /**
 * Create a document
 */
public function actionCreate()
{
    $model = new Documents();
    $user = Yii::$app->user->identity;

    // Set default values
    $model->uploaded_by = $user->id;
    $model->status = Documents::STATUS_DRAFT;
    $model->approval_status = Documents::APPROVAL_PENDING;

    $companyList = ($user->role === 'superadmin')
        ? ArrayHelper::map(Company::find()->all(), 'id', 'name')
        : [];

    // Get users for responsible person dropdown
    $usersList = ArrayHelper::map(
        Users::find()->where(['company_id' => $user->company_id])->all(), 
        'id', 
        'name'
    );

    if (Yii::$app->request->isPost) {
        // Load POST data FIRST
        $model->load(Yii::$app->request->post());
        
        // THEN get the uploaded file instance
        $model->file = UploadedFile::getInstance($model, 'file');

        // Auto-assign company for non-superadmin
        if ($user->role !== 'superadmin') {
            $model->company_id = $user->company_id;
        }

        // Check if file is uploaded
        if ($model->file && $model->file->tempName && file_exists($model->file->tempName)) {
            $fileName = time() . '_' . $model->file->name;
            $path = Yii::getAlias('@webroot/uploads/documents/' . $fileName);

            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0775, true);
            }

            if ($model->file->saveAs($path)) {
                $model->file_path = $fileName;
                $model->file_name = $model->file->name;
                $model->file_size = filesize($path);
                $model->file_type = $model->file->extension;
                
                // Calculate file hash
                $model->file_hash = hash_file('sha256', $path);
                
                // Now validate and save
                if ($model->validate()) {
                    if ($model->save(false)) { // Pass false to skip re-validation
                        $this->sendDocumentNotifications($model, 'created');
                        Yii::$app->session->setFlash('success', 'Document created successfully.');
                        return $this->redirect(['view', 'id' => $model->id]);
                    } else {
                        Yii::$app->session->setFlash('error', 'Failed to save document: ' . json_encode($model->errors));
                    }
                } else {
                    Yii::$app->session->setFlash('error', 'Validation failed: ' . json_encode($model->errors));
                }
            } else {
                Yii::$app->session->setFlash('error', 'File upload failed.');
                return $this->redirect(['create']);
            }
        } else {
            // No file uploaded or file doesn't exist
            Yii::$app->session->setFlash('error', 'Please upload a valid file.');
        }
    }

    return $this->render('create', compact('model', 'companyList', 'usersList'));
}

    /**
     * Update document
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        $companyList = ($user->role === 'superadmin')
            ? ArrayHelper::map(Company::find()->all(), 'id', 'name')
            : [];

        $usersList = ArrayHelper::map(
            Users::find()->where(['company_id' => $user->company_id])->all(), 
            'id', 
            'name'
        );

        $oldFilePath = $model->file_path;

        if ($model->load(Yii::$app->request->post())) {

            $model->file = UploadedFile::getInstance($model, 'file');

            if ($user->role !== 'superadmin') {
                $model->company_id = $user->company_id;
            }

            // Only upload new file if selected
            if ($model->file) {
                $this->handleFileUpload($model, $oldFilePath);
            }

            if ($model->save()) {
                $this->sendDocumentNotifications($model, 'updated');
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to update document.');
        }

        return $this->render('update', compact('model', 'companyList', 'usersList'));
    }

    /**
     * Create new version of document
     */
    public function actionCreateVersion($id)
    {
        $parentDoc = $this->findModel($id);
        $user = Yii::$app->user->identity;

        $model = new Documents();
        
        // Copy attributes from parent
        $model->attributes = $parentDoc->attributes;
        $model->id = null;
        $model->parent_document_id = $parentDoc->id;
        $model->uploaded_by = $user->id;
        $model->is_latest_version = true;
        $model->status = Documents::STATUS_DRAFT;
        $model->approval_status = Documents::APPROVAL_PENDING;
        
        // Increment version number
        $versionParts = explode('.', $parentDoc->version);
        $versionParts[count($versionParts) - 1]++;
        $model->version = implode('.', $versionParts);

        $companyList = ($user->role === 'superadmin')
            ? ArrayHelper::map(Company::find()->all(), 'id', 'name')
            : [];

        $usersList = ArrayHelper::map(
            Users::find()->where(['company_id' => $user->company_id])->all(), 
            'id', 
            'name'
        );

        if ($model->load(Yii::$app->request->post())) {
            $model->file = UploadedFile::getInstance($model, 'file');

            // File is required for new version
            if (!$model->file) {
                Yii::$app->session->setFlash('error', 'Please upload a file for the new version.');
                return $this->render('create-version', compact('model', 'parentDoc', 'companyList', 'usersList'));
            }

            if ($model->file) {
                $this->handleFileUpload($model);
            }

            if ($model->save()) {
                // Mark parent as not latest version
                $parentDoc->is_latest_version = false;
                $parentDoc->save(false);

                Yii::$app->session->setFlash('success', 'New version created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create-version', compact('model', 'parentDoc', 'companyList', 'usersList'));
    }

    /**
     * Publish document
     */
    public function actionPublish($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        if ($model->publish($user->id)) {
            $this->sendDocumentNotifications($model, 'published');
            Yii::$app->session->setFlash('success', 'Document published successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to publish document.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Approve document
     */
    public function actionApprove($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        $notes = Yii::$app->request->post('notes');

        if ($model->approve($user->id, $notes)) {
            $this->sendDocumentNotifications($model, 'approved');
            Yii::$app->session->setFlash('success', 'Document approved successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to approve document.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Reject document
     */
    public function actionReject($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        $reason = Yii::$app->request->post('reason');

        if (!$reason) {
            Yii::$app->session->setFlash('error', 'Please provide a rejection reason.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($model->reject($user->id, $reason)) {
            $this->sendDocumentNotifications($model, 'rejected');
            Yii::$app->session->setFlash('success', 'Document rejected.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to reject document.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Archive document
     */
    public function actionArchive($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        if ($model->archive($user->id)) {
            Yii::$app->session->setFlash('success', 'Document archived successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to archive document.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Delete document
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $path = Yii::getAlias('@webroot/uploads/documents/');

        // Delete all versions if this is a parent document
        if ($model->versions) {
            foreach ($model->versions as $version) {
                if ($version->file_path && file_exists($path . $version->file_path)) {
                    unlink($path . $version->file_path);
                }
                $version->delete();
            }
        }

        // Delete the file
        if ($model->file_path && file_exists($path . $model->file_path)) {
            unlink($path . $model->file_path);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Document deleted.');

        return $this->redirect(['index']);
    }

    /**
     * View document versions
     */
    public function actionVersions($id)
    {
        $model = $this->findModel($id);
        
        // If this is a version, get the parent
        if ($model->parent_document_id) {
            $parentDoc = Documents::findOne($model->parent_document_id);
        } else {
            $parentDoc = $model;
        }

        $versions = Documents::find()
            ->where(['parent_document_id' => $parentDoc->id])
            ->orWhere(['id' => $parentDoc->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('versions', compact('parentDoc', 'versions'));
    }

    /**
     * View file inline
     */
    public function actionViewFile($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('File does not exist.');
        }

        // Increment view count
        $model->incrementViewCount();

        return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => true]);
    }

    /**
     * Download document
     */
    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('error', 'File not found: ' . $model->file_name);
            return $this->redirect(['index']);
        }

        // Increment download count
        $model->incrementDownloadCount();

        $mimeType = @mime_content_type($filePath) ?: 'application/octet-stream';

        return Yii::$app->response->sendFile($filePath, $model->file_name, [
            'inline' => false,
            'mimeType' => $mimeType,
        ]);
    }

    /**
     * Verify document integrity
     */
    public function actionVerifyIntegrity($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('error', 'File not found.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $currentHash = hash_file('sha256', $filePath);

        if ($currentHash === $model->file_hash) {
            Yii::$app->session->setFlash('success', 'File integrity verified. Document has not been modified.');
        } else {
            Yii::$app->session->setFlash('error', 'File integrity check failed. Document may have been modified or corrupted.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * AJAX meetings by company
     */
    public function actionGetMeetings($company_id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $user = Yii::$app->user->identity;
        if ($user->role !== 'superadmin') {
            $company_id = $user->company_id;
        }

        return Meetings::find()
            ->where(['company_id' => $company_id])
            ->select(['id', 'title'])
            ->asArray()
            ->all();
    }

    /**
     * AJAX agenda items
     */
    public function actionGetAgendaItems($meeting_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return AgendaItems::find()
            ->where(['meeting_id' => $meeting_id])
            ->select(['id', 'title'])
            ->asArray()
            ->all();
    }

    /**
     * Get documents by category (AJAX)
     */
    public function actionGetByCategory($category)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return Documents::find()
            ->where(['category' => $category])
            ->andWhere(['is_published' => true])
            ->select(['id', 'title', 'document_number'])
            ->asArray()
            ->all();
    }

    /**
     * Search documents (AJAX)
     */
    public function actionSearch($q)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return Documents::find()
            ->where(['like', 'title', $q])
            ->orWhere(['like', 'description', $q])
            ->orWhere(['like', 'document_number', $q])
            ->limit(10)
            ->select(['id', 'title', 'document_number', 'category'])
            ->asArray()
            ->all();
    }

    /**
     * Notifications
     */
    private function sendDocumentNotifications($document, $action)
    {
        try {
            $userId = Yii::$app->user->id;

            // Meeting related document
            if ($document->meeting_id) {
                $meeting = Meetings::findOne($document->meeting_id);
                if ($meeting) {
                    switch ($action) {
                        case 'created':
                            NotificationService::notifyPapersUploaded($meeting, $userId);
                            break;
                        case 'updated':
                            NotificationService::notifyPapersUpdated($meeting, $userId);
                            break;
                        case 'published':
                            NotificationService::notifyDocumentPublished($document, $userId);
                            break;
                        case 'approved':
                            NotificationService::notifyDocumentApproved($document, $userId);
                            break;
                        case 'rejected':
                            NotificationService::notifyDocumentRejected($document, $userId);
                            break;
                    }
                    return;
                }
            }

            // Standalone document
            switch ($action) {
                case 'created':
                    NotificationService::notifyDocumentCreated($document, $userId);
                    break;
                case 'updated':
                    NotificationService::notifyDocumentUpdated($document, $userId);
                    break;
                case 'published':
                    NotificationService::notifyDocumentPublished($document, $userId);
                    break;
                case 'approved':
                    NotificationService::notifyDocumentApproved($document, $userId);
                    break;
                case 'rejected':
                    NotificationService::notifyDocumentRejected($document, $userId);
                    break;
            }

        } catch (\Exception $e) {
            Yii::error('Notification error: ' . $e->getMessage());
        }
    }

    /**
     * Find model
     */
    protected function findModel($id)
    {
        if ($model = Documents::findOne($id)) {
            return $model;
        }
        throw new NotFoundHttpException('Document not found.');
    }

    /**
     * File upload handling
     */
    protected function handleFileUpload($model, $oldFilePath = null)
    {
        $fileName = time() . '_' . $model->file->name;
        $path = Yii::getAlias('@webroot/uploads/documents/' . $fileName);

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0777, true);
        }

        if ($model->file->saveAs($path)) {
            $model->file_path = $fileName;
            $model->file_name = $model->file->name;
            $model->file_size = filesize($path);
            $model->file_type = $model->file->extension;
            
            // Calculate file hash for integrity
            $model->file_hash = hash_file('sha256', $path);

            // Delete old file if exists
            if ($oldFilePath) {
                $old = Yii::getAlias('@webroot/uploads/documents/' . $oldFilePath);
                if (file_exists($old)) unlink($old);
            }
        }
    }
}