<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use app\models\Documents;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class DocumentsController extends Controller
{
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

    public function actionCreate()
    {
        $model = new Documents();

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'file_path');

            if ($file) {
                // Save only the filename in DB
                $fileName = time() . '_' . str_replace(' ', '_', $file->baseName) . '.' . $file->extension;
                $uploadDir = Yii::getAlias('@webroot/uploads/documents/');

                // Ensure directory exists
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $file->saveAs($uploadDir . $fileName);
                $model->file_path = $fileName;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Document uploaded successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldFile = $model->file_path;

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'file_path');

            if ($file) {
                $fileName = time() . '_' . str_replace(' ', '_', $file->baseName) . '.' . $file->extension;
                $uploadDir = Yii::getAlias('@webroot/uploads/documents/');
                $file->saveAs($uploadDir . $fileName);
                $model->file_path = $fileName;

                // Optionally remove old file
                if ($oldFile && file_exists($uploadDir . $oldFile)) {
                    unlink($uploadDir . $oldFile);
                }
            } else {
                $model->file_path = $oldFile;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionViewFile($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (file_exists($filePath)) {
            return Yii::$app->response->sendFile($filePath);
        }

        throw new NotFoundHttpException('The requested file does not exist.');
    }

    public function actionDownloadFile($id)
    {
        $model = $this->findModel($id);
        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (file_exists($filePath)) {
            return Yii::$app->response->sendFile($filePath, $model->file_path);
        }

        throw new NotFoundHttpException('The requested file does not exist.');
    }

    protected function findModel($id)
    {
        if (($model = Documents::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested document does not exist.');
    }
}
