<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\models\Documents;
use app\models\DocumentsSearch;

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
                        'roles' => ['@'], // Only logged-in users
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
            $model->file = UploadedFile::getInstance($model, 'file');

            if ($model->file) {
                $this->handleFileUpload($model);

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Document uploaded successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } else {
                Yii::$app->session->setFlash('error', 'Please select a file to upload.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    /**
     * Updates an existing document
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldFilePath = $model->file_path;

        if ($model->load(Yii::$app->request->post())) {
            $model->file = UploadedFile::getInstance($model, 'file');

            if ($model->file) {
                $this->handleFileUpload($model, $oldFilePath);
            } else {
                // Keep old file if no new file uploaded
                $model->file_path = $oldFilePath;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Deletes an existing document
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $uploadDir = Yii::getAlias('@webroot/uploads/documents/');

        // Delete file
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
     * Preview or view a document inline in browser
     */
    public function actionViewFile($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }

        return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => true]);
    }

    /**
     * Force download a document
     */
    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }

        return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => false]);
    }

    /**
     * Finds the Documents model based on ID
     */
    protected function findModel($id)
    {
        if (($model = Documents::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested document does not exist.');
    }

    /**
     * Handles file upload and deletion of old file if needed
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

            // Delete old file if updating
            if ($oldFilePath && file_exists($uploadDir . $oldFilePath)) {
                unlink($uploadDir . $oldFilePath);
            }
        }
    }
}
