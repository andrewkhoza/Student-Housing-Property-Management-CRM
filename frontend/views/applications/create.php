<?php

use yii\helpers\Html;
use frontend\widgets\Alert;


/** @var yii\web\View $this */
/** @var app\models\Applications $model */

$this->title = 'New Application | ' . Yii::$app->params['siteName'];
$this->params['breadcrumbs'][] = ['label' => 'Applications', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applications-create">

    <h1><?= Html::encode($this->title) ?></h1>
    <div class="col-12" style="padding:0 20px;">
        <?= Alert::widget() ?>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'studentModel' => $studentModel, 
        'currentYear' => $currentYear,

    ]) ?>

</div>