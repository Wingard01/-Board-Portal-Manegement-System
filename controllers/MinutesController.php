<?php

namespace app\controllers;

use Yii;
use app\models\Minutes;
use app\models\Meetings;
use Mpdf\Mpdf;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;

class MinutesController extends CompanyBaseController
{
    public function actionCreate($meeting_id)
    {
        $meeting = $this->findMeetingModel($meeting_id);
        $model = new Minutes();
        $model->meeting_id = $meeting_id;
        $model->created_by = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post())) {
            $model->documentFile = UploadedFile::getInstance($model, 'documentFile');
            $model->uploadDocument();

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Minutes saved successfully.');
                return $this->redirect(['meetings/view', 'id' => $meeting_id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save minutes.');
            }
        }

        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $meeting = $model->meeting;

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'documentFile');
            if ($file) {
                $model->documentFile = $file;
                $model->uploadDocument();
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Minutes updated successfully.');
                return $this->redirect(['meetings/view', 'id' => $meeting->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'meeting' => $meeting,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $meeting_id = $model->meeting_id;

        if ($model->file_path && file_exists(Yii::getAlias('@webroot/') . $model->file_path)) {
            unlink(Yii::getAlias('@webroot/') . $model->file_path);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Minutes deleted successfully.');
        return $this->redirect(['meetings/view', 'id' => $meeting_id]);
    }

    public function actionGeneratePdf($meeting_id)
    {
        $meeting = $this->findMeetingModel($meeting_id);
        $minutes = Minutes::find()->where(['meeting_id' => $meeting->id])->all();

        $mpdf = new Mpdf(['tempDir' => Yii::getAlias('@runtime/mpdf')]);
        $html = $this->renderPartial('_minutes_pdf', [
            'meeting' => $meeting,
            'minutes' => $minutes,
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output('Meeting_' . $meeting->id . '_Minutes.pdf', 'I');
        exit;
    }

    protected function findModel($id)
    {
        if (($model = Minutes::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Minutes not found.');
    }

    protected function findMeetingModel($id)
    {
        if (($model = Meetings::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Meeting not found.');
    }
}
