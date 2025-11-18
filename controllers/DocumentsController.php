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
use yii\helpers\Json;
use app\models\Documents;
use app\models\DocumentsSearch;
use app\models\Meetings;
use app\models\AgendaItems;
use app\models\Company;
use app\components\NotificationService; 

class DocumentsController extends Controller
{
    /**
     * Behaviors for access control and HTTP verbs
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all documents
     */
    public function actionIndex()
    {
        $searchModel = new DocumentsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single document
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new document
     */
    public function actionCreate()
    {
        $model = new Documents();

        if ($model->load(Yii::$app->request->post())) {

            // Attach uploaded file
            $model->file = UploadedFile::getInstance($model, 'file');

            if ($model->file) {

                // Create unique file name
                $fileName = time() . '_' . $model->file->name;

                // Correct server save path
                $savePath = Yii::getAlias('@webroot/uploads/documents/' . $fileName);

                // Save file in folder
                if ($model->file->saveAs($savePath)) {

                    // Save only the file NAME in database
                    $model->file_name = $model->file->name;
                    $model->file_path = $fileName;

                    if ($model->save(false)) {
                        
                        // ✅ Send notifications after document is saved
                        $this->sendDocumentNotifications($model, 'created');
                        
                        Yii::$app->session->setFlash('success', 'Document uploaded successfully.');
                        return $this->redirect(['index']);
                    }
                }
            }

            Yii::$app->session->setFlash('error', 'Failed to upload document.');
        }

        $companyList = ArrayHelper::map(Company::find()->all(), 'id', 'name');

        return $this->render('create', [
            'model'       => $model,
            'companyList' => $companyList,
        ]);
    }

    /**
     * Updates an existing document
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // Build company list for dropdown
        $companies = Company::find()->orderBy(['parent_id' => SORT_ASC, 'name' => SORT_ASC])->all();
        $companyList = [];
        foreach ($companies as $company) {
            $companyList[$company->id] = $company->getHierarchyDisplay();
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->file = UploadedFile::getInstance($model, 'file');

            if ($model->file) {
                if ($model->save()) {
                    $this->handleFileUpload($model);
                    $model->save(false);
                    
                    // ✅ Send notifications after document is updated
                    $this->sendDocumentNotifications($model, 'updated');
                    
                    Yii::$app->session->setFlash('success', 'Document updated successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to update document: ' . Json::encode($model->errors));
                }
            } else {
                Yii::$app->session->setFlash('error', 'Please select a file.');
            }
        }

        return $this->render('update', [
            'model' => $model,
            'companyList' => $companyList,
        ]);
    }

    /**
     * Deletes an existing document
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $uploadDir = Yii::getAlias('@webroot/uploads/documents/');

        // Delete physical file
        if ($model->file_path && file_exists($uploadDir . $model->file_path)) {
            unlink($uploadDir . $model->file_path);
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Document deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete document.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Preview or view a document inline
     */
    public function actionViewFile($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('File does not exist.');
        }

        return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => true]);
    }

    /**
     * Force download
     */
    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('error', 'File not found: ' . $model->file_name);
            return $this->redirect(['index']);
        }

        if (!is_readable($filePath)) {
            Yii::$app->session->setFlash('error', 'File is not readable: ' . $model->file_name);
            return $this->redirect(['index']);
        }

        return Yii::$app->response->sendFile($filePath, $model->file_name, [
            'inline' => false,
            'mimeType' => mime_content_type($filePath)
        ]);
    }

    /**
     * AJAX: Get meetings by company_id
     */
    public function actionGetMeetings($company_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        return Meetings::find()
            ->where(['company_id' => $company_id])
            ->select(['id', 'title'])
            ->asArray()
            ->all();
    }

    /**
     * AJAX: Get agenda items by meeting_id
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
     * ✅ NEW: Send document notifications
     */
    private function sendDocumentNotifications($document, $action = 'created')
    {
        try {
            $uploaderId = Yii::$app->user->id;
            
            // Check if document is related to a meeting
            if ($document->meeting_id) {
                $meeting = Meetings::findOne($document->meeting_id);
                
                if ($meeting) {
                    // Document is for a meeting (board papers)
                    if ($action === 'created') {
                        NotificationService::notifyPapersUploaded($meeting, $uploaderId);
                    } else {
                        NotificationService::notifyPapersUpdated($meeting, $uploaderId);
                    }
                    
                    Yii::info("Meeting document notification sent for meeting {$meeting->id}", __METHOD__);
                    return;
                }
            }
            
            // Document is standalone (not for a meeting)
            NotificationService::notifyStandaloneDocumentUploaded($document, $uploaderId, $action);
            Yii::info("Standalone document notification sent for document {$document->id}", __METHOD__);
            
        } catch (\Exception $e) {
            Yii::error("Failed to send document notifications: " . $e->getMessage(), __METHOD__);
        }
    }

    /**
     * Find document model
     */
    protected function findModel($id)
    {
        if (($model = Documents::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Document not found.');
    }

    /**
     * Handle file upload
     */
    protected function handleFileUpload($model, $oldFilePath = null)
    {
        $fileName = time() . '_' . $model->file->baseName . '.' . $model->file->extension;
        $uploadDir = Yii::getAlias('@webroot/uploads/documents/');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if ($model->file->saveAs($uploadDir . $fileName)) {

            $model->file_path = $fileName;
            $model->file_name = $model->file->baseName . '.' . $model->file->extension;
            $model->file_type = $model->file->extension;
            $model->file_size = $model->file->size;

            if ($oldFilePath && file_exists($uploadDir . $oldFilePath)) {
                unlink($uploadDir . $oldFilePath);
            }
        }
    }
}