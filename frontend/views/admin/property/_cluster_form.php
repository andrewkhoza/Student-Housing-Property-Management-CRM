<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Property;

/* @var $this yii\web\View */
/* @var $model app\models\UnitCluster */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="unit-cluster-form p-4 bg-white rounded-4 shadow-sm">

    <?php $form = ActiveForm::begin([
        'id' => 'unit-cluster-creation-form',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold small text-muted mb-1'],
            'inputOptions' => ['class' => 'form-control border-0 bg-light rounded-3 py-2'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Unit Structure Of
                <?= $property->name ?></h5>
            <hr class="mt-0 opacity-10">
        </div>
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'name')->textInput(['placeholder' => 'e.g., Unit 302 or Flat 4B']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'gender')->dropDownList([
                'male' => 'Male Students Only',
                'female' => 'Female Students Only',
                'mixed' => 'Mixed (Not Recommended for Shared Units)'
            ], ['prompt' => 'Select Gender Policy']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'status')->dropDownList([
                'active' => 'Active',
                'maintenance' => 'Under Maintenance',
                'offline' => 'Offline'
            ]) ?>
        </div>

        <div class="col-lg-12 mt-4 mb-4">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Communal Facilities
            </h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'communal_kitchen')->dropDownList([
                1 => 'Yes, contains communal kitchen',
                0 => 'No'
            ]) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'communal_lounge')->dropDownList([
                1 => 'Yes, contains communal lounge',
                0 => 'No'
            ]) ?>
        </div>

        <?php 
            // Note: If you add Sluggable and Timestamp behaviors to this model, 
            // you can delete these hidden fields entirely.
        ?>
        <?= $form->field($model, 'created_at')->hiddenInput(['value' => date('Y-m-d H:i:s')])->label(false) ?>
        <?= $form->field($model, 'updated_at')->hiddenInput(['value' => date('Y-m-d H:i:s')])->label(false) ?>
    </div>

    <div class="form-group mt-4 text-end pt-4 border-top">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light rounded-pill px-4 me-2']) ?>
        <?= Html::submitButton('Save Unit Cluster', ['class' => 'btn btn-indalo rounded-pill px-5 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>