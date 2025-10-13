<?php

namespace app\controllers;

use Yii;
use app\models\Documents;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class DocumentsController extends Controller
{
   public function actionIndex()
{
    $searchModel = new \app\models\DocumentsSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}


    
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

public function actionCreate()
{
    $model = new Documents();

    if ($model->load(Yii::$app->request->post())) {

        $file = UploadedFile::getInstance($model, 'file_path');

        if ($file) {
            // Absolute path to your uploads folder inside /web/
            $uploadDir = Yii::getAlias('@webroot/uploads/documents/');

            // Create folder if it doesn’t exist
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
            // Flash success message
            Yii::$app->session->setFlash('success', 'Document uploaded successfully!');
            // Redirect to documents index
            return $this->redirect(['index']);
        }
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}


   public function actionUpdate($id)
{
    $model = $this->findModel($id);

    if ($model->load(Yii::$app->request->post())) {

        $file = UploadedFile::getInstance($model, 'file_path');
        if ($file) {
            $fileName = time().'_'.$file->name;
            $file->saveAs('uploads/documents/'.$fileName);

            $model->file_name = $file->name;
            $model->file_path = 'uploads/documents/'.$fileName;
            $model->file_type = $file->extension;
            $model->file_size = $file->size;
        }

        if ($model->save()) {
            // Set flash message for successful update
            Yii::$app->session->setFlash('success', 'Document updated successfully.');

            // Redirect to index page
            return $this->redirect(['index']);
        }
    }

    return $this->render('update', [
        'model' => $model,
    ]);
}


    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Documents::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested document does not exist.');
    }
}
