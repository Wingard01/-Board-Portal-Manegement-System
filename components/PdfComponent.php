<?php
namespace app\components;

use Yii;
use yii\base\Component;
use kartik\mpdf\Pdf;

class PdfComponent extends Component
{
    public function generatePdf($content, $filename = 'report.pdf')
    {
        $pdf = new Pdf([
            'mode' => Pdf::MODE_UTF8,
            'format' => Pdf::FORMAT_A4,
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'destination' => Pdf::DEST_BROWSER,
            'content' => $content,
            'cssFile' => '@vendor/kartik-v/yii2-mpdf/src/assets/kv-mpdf-bootstrap.min.css',
            'cssInline' => '.table { width: 100%; } .text-success { color: #28a745; } .text-warning { color: #ffc107; } .text-danger { color: #dc3545; }',
            'options' => ['title' => 'Company Report'],
            'methods' => [
                'SetHeader' => ['Company Reports'],
                'SetFooter' => ['{PAGENO}'],
            ]
        ]);

        return $pdf->render();
    }
}