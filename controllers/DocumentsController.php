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
                'actions' => ['delete' => ['POST']],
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
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Create a document
     */
    public function actionCreate()
    {
        $model = new Documents();
        $user = Yii::$app->user->identity;

        $companyList = ($user->role === 'superadmin')
            ? ArrayHelper::map(Company::find()->all(), 'id', 'name')
            : [];

        if ($model->load(Yii::$app->request->post())) {

            $model->file = UploadedFile::getInstance($model, 'file');

            // Auto-assign company for non-superadmin
            if ($user->role !== 'superadmin') {
                $model->company_id = $user->company_id;
            }

            // File uploaded?
            if ($model->file) {
                $fileName = time() . '_' . $model->file->name;
                $path = Yii::getAlias('@webroot/uploads/documents/' . $fileName);

                if ($model->file->saveAs($path)) {
                    $model->file_path = $fileName;
                    $model->file_name = $model->file->name;
                } else {
                    Yii::$app->session->setFlash('error', 'File upload failed.');
                    return $this->redirect(['create']);
                }
            }

            if ($model->save(false)) {
                $this->sendDocumentNotifications($model, 'created');
                Yii::$app->session->setFlash('success', 'Document uploaded successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', compact('model', 'companyList'));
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

            if ($model->save(false)) {
                $this->sendDocumentNotifications($model, 'updated');
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to update document.');
        }

        return $this->render('update', compact('model', 'companyList'));
    }

    /**
     * Delete document
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $path = Yii::getAlias('@webroot/uploads/documents/');

        if ($model->file_path && file_exists($path . $model->file_path)) {
            unlink($path . $model->file_path);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Document deleted.');

        return $this->redirect(['index']);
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

        return Yii::$app->response->sendFile($filePath, $model->file_name, ['inline' => true]);
    }

    /**
     * Download (FIXED)
     */
    public function actionDownload($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        // 🔥 FIX: Check if file exists before downloading
        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('error', 'File not found: ' . $model->file_name);
            return $this->redirect(['index']);
        }

        // 🔥 FIX: Avoid mime_content_type crash
        $mimeType = @mime_content_type($filePath) ?: 'application/octet-stream';

        return Yii::$app->response->sendFile($filePath, $model->file_name, [
            'inline' => false,
            'mimeType' => $mimeType,
        ]);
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
                    $action === 'created'
                        ? NotificationService::notifyPapersUploaded($meeting, $userId)
                        : NotificationService::notifyPapersUpdated($meeting, $userId);
                    return;
                }
            }

            // Standalone document
            $action === 'created'
                ? NotificationService::notifyDocumentCreated($document, $userId)
                : NotificationService::notifyDocumentUpdated($document, $userId);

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

            if ($oldFilePath) {
                $old = Yii::getAlias('@webroot/uploads/documents/' . $oldFilePath);
                if (file_exists($old)) unlink($old);
            }
        }
    }
}
