<?php

namespace app\controllers;

use Yii;
use app\models\Documents;
use app\models\DocumentsSearch;
use app\components\NotificationService;  // ADD THIS LINE
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use  app\models\Notification;


class DocumentsController extends CompanyBaseController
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
                // FIX: Qualify company_id to avoid ambiguity
                $dataProvider->query->andWhere(['documents.company_id' => $companyId]);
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
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->company_id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * VIEW/OPEN FILE IN BROWSER
     */
    public function actionViewFile($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->company_id);

        $filePath = Yii::getAlias('@webroot/') . $model->file_path;

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $officeFormats = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        if (in_array($extension, $officeFormats)) {
            Yii::$app->session->setFlash('info', 'Office documents will be downloaded. Please open with Microsoft Office, LibreOffice, or Google Docs.');
            return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => false]);
        }

        $mimeTypes = [
            'pdf' => 'application/pdf',
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
        ];

        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $mimeType);
        Yii::$app->response->headers->add('Content-Disposition', 'inline; filename="' . $model->file_name . '"');
        Yii::$app->response->headers->add('Content-Length', filesize($filePath));
        Yii::$app->response->content = file_get_contents($filePath);

        return Yii::$app->response;
    }

    /**
     * DOWNLOAD FILE (forces download)
     */
    public function actionDownloadFile($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->company_id);

        $filePath = Yii::getAlias('@webroot/') . $model->file_path;

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }

        return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => false]);
    }

    /**
     * Creates a new Document.
     */
    public function actionCreate()
    {
        $model = new Documents();

        if ($model->load(Yii::$app->request->post())) {
            if (!Yii::$app->user->identity->isSuperAdmin()) {
                $companyId = Yii::$app->session->get('company_id');
                if ($companyId) {
                    $model->company_id = $companyId;
                }
            }

            $file = UploadedFile::getInstance($model, 'file_path');

            if ($file) {
                $uploadDir = Yii::getAlias('@webroot/uploads/documents/');
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $fileName = time() . '_' . $file->baseName . '.' . $file->extension;

                if ($file->saveAs($uploadDir . $fileName)) {
                    $model->file_name = $file->name;
                    $model->file_path = 'uploads/documents/' . $fileName;
                    $model->file_type = $file->extension;
                    $model->file_size = $file->size;
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to save uploaded file.');
                    return $this->render('create', ['model' => $model]);
                }
            }

            $model->uploaded_by = Yii::$app->user->id;

            if ($model->save()) {
                // SEND NOTIFICATION ABOUT NEW DOCUMENT
                NotificationService::notifyDocumentUploaded($model, null, Yii::$app->user->id);
                
                Yii::$app->session->setFlash('success', 'Document uploaded successfully!');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save document.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    /**
     * Updates an existing Document.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->company_id);

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'file_path');
            if ($file) {
                $oldFilePath = Yii::getAlias('@webroot/') . $model->file_path;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }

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
                // OPTIONAL: Send notification about document update
                // NotificationService::notifyDocumentUpdated($model, null, Yii::$app->user->id);
                
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update document.');
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Deletes an existing Document.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->company_id);

        $filePath = Yii::getAlias('@webroot/') . $model->file_path;
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Document deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete document.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds a document safely based on user company.
     */
    protected function findModel($id)
    {
        $query = $this->getCompanyQuery(Documents::class);
        $model = $query->andWhere(['documents.id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested document does not exist.');
        }

        return $model;
    }
}