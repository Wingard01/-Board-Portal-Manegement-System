<?php
namespace app\widgets;

use yii\base\Widget;
use yii\helpers\Html;

class ReportFilterWidget extends Widget
{
    public $model;
    public $form;

    public function run()
    {
        return $this->render('_report_filters', [
            'model' => $this->model,
            'form' => $this->form,
        ]);
    }
}