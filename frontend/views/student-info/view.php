<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\StudentInfo $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Student Infos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="student-info-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'user_id',
            'id_number',
            'dob',
            'gender',
            'phone',
            'address:ntext',
            'institution',
            'student_number',
            'course',
            'year_of_study',
            'funding_type',
            'bursary_name',
            'next_of_kin_name',
            'next_of_kin_cell',
            'date_created',
            'date_updated',
        ],
    ]) ?>

</div>
