<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StudentInfo $model */

$this->title = 'Create Student Info';
$this->params['breadcrumbs'][] = ['label' => 'Student Infos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="student-info-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
