<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web/web';
    public $css = [
         'vendors/mdi/css/materialdesignicons.min.css',
        'vendors/flag-icon-css/css/flag-icon.min.css',
        'vendors/css/vendor.bundle.base.css',
        'vendors/font-awesome/css/font-awesome.min.css',
        'vendors/bootstrap-datepicker/bootstrap-datepicker.min.css',
        'css/style.css',
        'css/site.css',
    ];
    public $js = [
        'vendors/js/vendor.bundle.base.js',
        'vendors/chart.js/Chart.min.js',
        'vendors/jquery-circle-progress/js/circle-progress.min.js',
        'js/off-canvas.js',
         'js/chart.js',
          'js/codemirror.js',
           
            'js/file-upload.js',
        'js/hoverable-collapse.js',
        'js/misc.js',
        'js/dashboard.js',
        
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset'
    ];
}




