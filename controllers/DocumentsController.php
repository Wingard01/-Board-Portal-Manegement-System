<?php

namespace app\controllers;

use Yii;
use app\models\Documents;
use app\models\DocumentsSearch;
// Remove: use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class DocumentsController extends CompanyBaseController  // ← Extend CompanyBaseController
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'view-file', 'download-file'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('documents.view') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('documents.create') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('documents.update') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('documents.delete') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    Yii::$app->session->setFlash('error', 'You are not allowed to access this page.');
                    return $this->redirect(['site/index']);
                },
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
     * Lists all Documents for the current company.
     * Super admin sees all documents across all companies.
     * Regular users only see documents from their company.
     */
    public function actionIndex()
    {
        $searchModel = new DocumentsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        // Apply company filter for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $companyId = Yii::$app->session->get('company_id');
            if ($companyId) {
                $dataProvider->query->andWhere(['company_id' => $companyId]);
            } else {
                // If regular user has no company, show empty result
                $dataProvider->query->andWhere('1=0');
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    /**
     * Displays a single document.
     * Users can only view documents from their company.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to view this document
        $this->checkCompanyAccess($model->company_id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * VIEW/OPEN FILE IN BROWSER (for reading)
     * Users can only view files from their company.
     */
    public function actionViewFile($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to view this document
        $this->checkCompanyAccess($model->company_id);
        
        // Get the full file path
        $filePath = Yii::getAlias('@webroot/') . $model->file_path;
        
        // Check if file exists
        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }
        
        // Get file extension
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        // For Word/Excel/PowerPoint files on local server
        $officeFormats = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        if (in_array($extension, $officeFormats)) {
            // On local server, office files cannot be viewed online
            // Download them so users can open with their installed software
            Yii::$app->session->setFlash('info', 'Office documents will be downloaded. Please open with Microsoft Office, LibreOffice, or Google Docs on your computer.');
            return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => false]);
        }
        
        // For PDF, images, text files - open in browser
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
        ];
        
        $mimeType = isset($mimeTypes[$extension]) ? $mimeTypes[$extension] : 'application/octet-stream';
        
        // Read file content
        $fileContent = file_get_contents($filePath);
        
        // Set headers to display inline
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $mimeType);
        Yii::$app->response->headers->add('Content-Disposition', 'inline; filename="' . $model->file_name . '"');
        Yii::$app->response->headers->add('Content-Length', filesize($filePath));
        Yii::$app->response->content = $fileContent;
        
        return Yii::$app->response;
    }

    /**
     * DOWNLOAD FILE (forces download)
     * Users can only download files from their company.
     */
    public function actionDownloadFile($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to download this document
        $this->checkCompanyAccess($model->company_id);
        
        // Get the full file path
        $filePath = Yii::getAlias('@webroot/') . $model->file_path;
        
        // Check if file exists
        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }
        
        // Force download
        return Yii::$app->response->sendFile($filePath, $model->file_name, [
            'inline' => false // Forces download
        ]);
    }

    /**
     * Creates a new Document for the current company.
     * Automatically sets company_id for regular users.
     */
    public function actionCreate()
    {
        $model = new Documents();

        if ($model->load(Yii::$app->request->post())) {
            // Auto-set company_id for regular users
            if (!Yii::$app->user->identity->isSuperAdmin()) {
                $companyId = Yii::$app->session->get('company_id');
                if ($companyId) {
                    $model->company_id = $companyId;
                }
            }

            $file = UploadedFile::getInstance($model, 'file_path');

            if ($file) {
                // Absolute path to your uploads folder inside /web/
                $uploadDir = Yii::getAlias('@webroot/uploads/documents/');

                // Create folder if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                // Generate unique filename
                $fileName = time() . '_' . $file->baseName . '.' . $file->extension;

                // Save the file
                if ($file->saveAs($uploadDir . $fileName)) {
                    // Store details in DB
                    $model->file_name = $file->name;
                    $model->file_path = 'uploads/documents/' . $fileName; // relative path for web access
                    $model->file_type = $file->extension;
                    $model->file_size = $file->size;
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to save uploaded file.');
                    return $this->render('create', ['model' => $model]);
                }
            }

            $model->uploaded_by = Yii::$app->user->id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Document uploaded successfully!');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save document. Please check your input.');
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Document.
     * Users can only update documents from their company.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to update this document
        $this->checkCompanyAccess($model->company_id);

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'file_path');
            if ($file) {
                // Delete old file if exists
                $oldFilePath = Yii::getAlias('@webroot/') . $model->file_path;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }

                // Save new file
                $fileName = time() . '_' . $file->name;
                $uploadDir = Yii::getAlias('@webroot/uploads/documents/');
                if ($file->saveAs($uploadDir . $fileName)) {
                    $model->file_name = $file->name;
                    $model->file_path = 'uploads/documents/' . $fileName;
                    $model->file_type = $file->extension;
                    $model->file_size = $file->size;
                }
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update document.');
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Document.
     * Users can only delete documents from their company.
     * Also deletes the physical file.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to delete this document
        $this->checkCompanyAccess($model->company_id);

        // Delete physical file first
        $filePath = Yii::getAlias('@webroot/') . $model->file_path;
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete database record
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Document deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete document.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the Documents model based on its primary key value.
     * Regular users can only find documents from their company.
     * 
     * @param int $id
     * @return Documents the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Documents::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested document does not exist.');
        }

        return $model;
    }
}