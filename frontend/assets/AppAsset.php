<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css', // This is where we will put your Indalo brand colors
    ];
    public $js = [
        'js/q.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        
        // SWITCHED FROM BOOTSTRAP 4 TO 5 HERE:
        'yii\bootstrap5\BootstrapAsset',       // Loads Bootstrap 5 CSS
        'yii\bootstrap5\BootstrapPluginAsset', // Loads Bootstrap 5 JS (Modals, Dropdowns)
        
        // 'yii\bootstrap4\BootstrapPluginAsset', // <-- Old BS4 (Remove or Comment out)
        
        // Keep your FontAwesome if you are using this extension, 
        // otherwise you can use the CDN link I gave earlier.
        '\rmrevin\yii\fontawesome\AssetBundle' 
    ];
}