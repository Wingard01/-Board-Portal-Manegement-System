<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Minutes;
use app\models\Meetings;
use Mpdf\Mpdf;
use yii\web\NotFoundHttpException;

class MinutesController extends Controller
{
    public function actionCreate($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new NotFoundHttpException('Meeting not found.');
        }

        $model = new Minutes();
        $model->meeting_id = $meeting_id;
        $model->created_by = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Minutes saved successfully.');
            return $this->redirect(['meetings/view', 'id' => $meeting_id]); // Redirect back to the meeting view
        }

        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting
        ]);
    }

    public function actionUpdate($id)
    {
        $model = Minutes::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Minutes not found.');
        }

        $meeting = $model->meeting;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Minutes updated successfully.');
            return $this->redirect(['meetings/view', 'id' => $meeting->id]); // Redirect back to the meeting view
        }

        return $this->render('update', [
            'model' => $model,
            'meeting' => $meeting
        ]);
    }

    public function actionDelete($id)
    {
        $model = Minutes::findOne($id);
        if ($model) {
            $meeting_id = $model->meeting_id;
            $model->delete();
            Yii::$app->session->setFlash('success', 'Minutes deleted successfully.');
            return $this->redirect(['meetings/view', 'id' => $meeting_id]);
        }
        throw new NotFoundHttpException('Minutes not found.');
    }


   public function actionGeneratePdf($meeting_id)
{
    $meeting = Meetings::findOne($meeting_id);
    if (!$meeting) {
        throw new \yii\web\NotFoundHttpException('Meeting not found.');
    }

    // Fetch all minutes for this meeting
    $minutes = Minutes::find()->where(['meeting_id' => $meeting->id])->all();

    // Initialize mPDF with writable folder
    $mpdf = new \Mpdf\Mpdf([
        'tempDir' => Yii::getAlias('@runtime/mpdf')
    ]);

    // Render partial view for PDF content
    $html = $this->renderPartial('_minutes_pdf', [
        'meeting' => $meeting,
        'minutes' => $minutes,
    ]);

    $mpdf->WriteHTML($html);

    // Output PDF to browser
    $mpdf->Output('Meeting_' . $meeting->id . '_Minutes.pdf', 'I');
    exit;
}

}




