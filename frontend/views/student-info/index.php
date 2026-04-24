<?php

use app\models\StudentInfo;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\StudentInfoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Student Infos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="student-info-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Student Info', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'user_id',
            'id_number',
            'dob',
            'gender',
            //'phone',
            //'address:ntext',
            //'institution',
            //'student_number',
            //'course',
            //'year_of_study',
            //'funding_type',
            //'bursary_name',
            //'next_of_kin_name',
            //'next_of_kin_cell',
            //'date_created',
            //'date_updated',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, StudentInfo $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
