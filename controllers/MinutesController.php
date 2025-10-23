<?php
namespace app\controllers;

use Yii;
// Remove: use yii\web\Controller;
use app\models\Minutes;
use app\models\Meetings;
use Mpdf\Mpdf;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class MinutesController extends CompanyBaseController  // ← Extend CompanyBaseController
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
                        'actions' => ['create', 'update', 'delete', 'generate-pdf'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('minutes.manage') || Yii::$app->user->identity->isSuperAdmin();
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
     * Creates new Minutes for a meeting.
     * Users can only create minutes for meetings from their company.
     */
    public function actionCreate($meeting_id)
    {
        // Find meeting using company-filtered query
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        $model = new Minutes();
        $model->meeting_id = $meeting_id;
        $model->created_by = Yii::$app->user->id;
        
        // Auto-set company_id for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = $meeting->company_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            // Ensure company_id is set for regular users
            if (!Yii::$app->user->identity->isSuperAdmin() && empty($model->company_id)) {
                $model->company_id = $meeting->company_id;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Minutes saved successfully.');
                return $this->redirect(['meetings/view', 'id' => $meeting_id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to save minutes. Please check your input.');
            }
        }

        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting
        ]);
    }

    /**
     * Updates existing Minutes.
     * Users can only update minutes from their company.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to these minutes
        $this->checkCompanyAccess($model->company_id);

        $meeting = $model->meeting;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Minutes updated successfully.');
            return $this->redirect(['meetings/view', 'id' => $meeting->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'meeting' => $meeting
        ]);
    }

    /**
     * Deletes existing Minutes.
     * Users can only delete minutes from their company.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to delete these minutes
        $this->checkCompanyAccess($model->company_id);

        $meeting_id = $model->meeting_id;
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Minutes deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete minutes.');
        }

        return $this->redirect(['meetings/view', 'id' => $meeting_id]);
    }

    /**
     * Generates PDF for meeting minutes.
     * Users can only generate PDFs for meetings from their company.
     */
    public function actionGeneratePdf($meeting_id)
    {
        // Find meeting using company-filtered query
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        // Fetch minutes using company-filtered query
        $minutes = $this->getCompanyQuery(Minutes::class)
                      ->andWhere(['meeting_id' => $meeting->id])
                      ->all();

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

    /**
     * Finds the Minutes model based on its primary key value.
     * Regular users can only find minutes from their company.
     * 
     * @param int $id
     * @return Minutes the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Minutes::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested minutes do not exist.');
        }

        return $model;
    }

    /**
     * Finds the Meetings model based on its primary key value.
     * Regular users can only find meetings from their company.
     * 
     * @param int $id
     * @return Meetings the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findMeetingModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Meetings::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested meeting does not exist.');
        }

        return $model;
    }
}