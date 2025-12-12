<?php

namespace app\controllers;

use Yii;
use app\models\Minutes;
use app\models\Meetings;
use app\models\Users;
use Mpdf\Mpdf;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class MinutesController extends \yii\web\Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

// In MinutesController.php actionCreate() method
public function actionCreate($meeting_id)
{
    // Fetch the meeting first
    $meeting = Meetings::findOne($meeting_id);
    
    if (!$meeting) {
        throw new NotFoundHttpException('The requested meeting does not exist.');
    }
    
    // Fetch users for the approved_by dropdown
    $users = \app\models\User::find()
        ->select(['id', 'username'])
        ->orderBy(['username' => SORT_ASC])
        ->all();
    
    $model = new Minutes();
    $model->meeting_id = $meeting_id;
    $model->created_by = Yii::$app->user->id;

    if ($model->load(Yii::$app->request->post())) {
        // Handle file upload first
        $uploadedFile = UploadedFile::getInstance($model, 'documentFile');
        
        if ($uploadedFile !== null) {
            // Generate unique filename
            $fileName = Yii::$app->security->generateRandomString() . '.' . $uploadedFile->extension;
            $filePath = 'uploads/minutes/' . $fileName;
            
            // Create directory if it doesn't exist
            $uploadDir = Yii::getAlias('@webroot/uploads/minutes/');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Save the file FIRST
            if ($uploadedFile->saveAs($uploadDir . $fileName)) {
                $model->file_path = $filePath;
            }
        }
        
        // If not approved, clear approved_by
        if ($model->status != 'approved') {
            $model->approved_by = null;
        }

        // Validate and save the model
        if ($model->validate() && $model->save()) {
            Yii::$app->session->setFlash('success', 'Minutes created successfully.');
            return $this->redirect(['meetings/view', 'id' => $meeting_id]);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to save minutes. Please check the form.');
            // Remove the file if model validation failed
            if (isset($fileName) && file_exists($uploadDir . $fileName)) {
                unlink($uploadDir . $fileName);
            }
        }
    }

    return $this->render('create', [
        'model' => $model,
        'meeting' => $meeting,
        'users' => $users,  // Add this line
        'meeting_id' => $meeting_id,
    ]);
}

    /**
     * UPDATE MINUTES
     */
  public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        $meeting = $model->meeting;
        
        if (!$meeting) {
            throw new NotFoundHttpException("The associated meeting for these minutes was not found.");
        }

        // Check if user has access to these minutes (based on meeting's company)
        if ($meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to update these minutes.');
        }

        // Load users from same company for approved_by dropdown
        $users = Users::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        if ($model->load(Yii::$app->request->post())) {
            // Handle file removal checkbox
            if (Yii::$app->request->post('removeFile', 0)) {
                $model->removeFile();
            }

            // Handle file upload
            $model->documentFile = UploadedFile::getInstance($model, 'documentFile');
            if ($model->documentFile && $model->documentFile->size > 0) {
                if (!$model->uploadDocument()) {
                    Yii::$app->session->setFlash('error', 'Failed to upload document.');
                    return $this->refresh();
                }
            }

            // If not approved, clear approved_by
            if ($model->status != 'approved') {
                $model->approved_by = null;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Minutes updated successfully.');
                return $this->redirect(['meetings/view', 'id' => $meeting->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update minutes. Please check the form.');
            }
        }

        $meeting = $model->meeting;
$companyUsers = Users::find()
    ->where(['company_id' => $meeting->company_id])
    ->all();

        return $this->render('update', [
            'model' => $model,
            'meeting' => $meeting,
            'users' => $users,
        ]);
    }

    /**
     * DELETE MINUTES
     */
    public function actionDelete($id)
    {
        $user = Yii::$app->user->identity;
        $model = $this->findModel($id);
        
        // Check if user has access to these minutes (based on meeting's company)
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to delete these minutes.');
        }

        $meeting_id = $model->meeting_id;
        
        // Delete file if exists
        $model->removeFile();
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Minutes deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete minutes.');
        }

        return $this->redirect(['meetings/view', 'id' => $meeting_id]);
    }

    /**
     * AJAX REMOVE FILE ONLY
     */
    public function actionRemoveFile()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $id = Yii::$app->request->post('id');
        $user = Yii::$app->user->identity;
        $model = $this->findModel($id);
        
        // Check access
        if ($model->meeting->company_id != $user->company_id) {
            return ['success' => false, 'message' => 'Unauthorized access.'];
        }

        if ($model->removeFile() && $model->save(false)) {
            return ['success' => true, 'message' => 'File removed successfully.'];
        }

        return ['success' => false, 'message' => 'Failed to remove file.'];
    }

    /**
     * GENERATE PDF FOR MINUTES
     */
    public function actionGeneratePdf($meeting_id)
    {
        $user = Yii::$app->user->identity;
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check access
        if ($meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view these minutes.');
        }

        $minutes = Minutes::find()->where(['meeting_id' => $meeting->id])->all();

        $mpdf = new Mpdf([
            'tempDir' => Yii::getAlias('@runtime/mpdf'),
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
        ]);

        $html = $this->renderPartial('_minutes_pdf', [
            'meeting' => $meeting,
            'minutes' => $minutes,
        ]);

        $mpdf->WriteHTML($html);
        $mpdf->Output('Meeting_' . $meeting->id . '_Minutes.pdf', 'I');
        exit;
    }

    /**
     * Print individual minute
     * @param integer $id
     * @return mixed
     */
    public function actionPrint($id)
    {
        $user = Yii::$app->user->identity;
        $model = $this->findModel($id);
        
        // Check access
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view these minutes.');
        }
        
        return $this->render('print', [
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Minutes model
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $user = Yii::$app->user->identity;
        $model = $this->findModel($id);
        
        // Check access
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view these minutes.');
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * FIND MINUTES MODEL
     */
    protected function findModel($id)
    {
        if (($model = Minutes::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Minutes not found.');
    }

    /**
     * FIND MEETING MODEL
     */
    protected function findMeetingModel($id)
    {
        if (($model = Meetings::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Meeting not found.');
    }
}