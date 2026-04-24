<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use wbraganca\dynamicform\DynamicFormWidget;

$this->title = 'Add Rooms to ' . $unit->name;
?>

<div class="room-batch-create">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Inventory Expansion
            </h2>
            <p class="text-muted">Registering multiple rooms for <strong><?= Html::encode($unit->name) ?></strong>
            </p>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['id' => 'rooms-batch-form']); ?>

    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper',
        'widgetBody' => '.container-items',
        'widgetItem' => '.item',
        'limit' => 20, // Max rooms per cluster
        'min' => 1,
        'insertButton' => '.add-room',
        'deleteButton' => '.remove-room',
        'model' => $model[0],
        'formId' => 'rooms-batch-form',
        'formFields' => [
            'room_number',
            'type',
            'max_occupants',
            'monthly_payments',
        ],
    ]); ?>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-dark mb-0">Room Inventory List</h5>
            <button type="button" class="add-room btn btn-indalo btn-sm rounded-pill px-4">
                <i class="fa fa-plus me-1"></i> Add Room Row
            </button>
        </div>

        <div class="container-items">
            <?php foreach ($model as $index => $modelRoom){ ?>
            <div class="item card border-0 bg-light rounded-4 mb-3 p-4 position-relative">
                <div class="mb-3 d-flex align-items-center">
                    <div class="room-number-badge bg-white text-indalo-purple rounded-circle shadow-sm d-flex align-items-center justify-content-center me-2"
                        style="width: 30px; height: 30px; font-weight: bold;">
                        <?= $index + 1 ?>
                    </div>
                    <h6 class="fw-bold mb-0">Room Configuration</h6>
                </div>

                <div class="row g-3">
                    <div class="col-md-3">
                        <?= $form->field($modelRoom, "[{$index}]room_number")->textInput([
                                'class' => 'form-control border-0 bg-white rounded-3 py-2',
                                'placeholder' => 'e.g. Room 101'
                            ]) ?>
                    </div>

                    <div class="col-md-3">
                        <?= $form->field($modelRoom, "[{$index}]type")->dropDownList([
                                'single' => 'Single Room',
                                'sharing' => 'Sharing (Double)',
                                'dorm' => 'Dormitory',
                            ], [
                                'class' => 'form-select border-0 bg-white rounded-3 py-2',
                                'prompt' => 'Select Type...'
                            ]) ?>
                    </div>

                    <div class="col-md-3">
                        <?= $form->field($modelRoom, "[{$index}]max_occupants")->textInput([
                                'type' => 'number',
                                'class' => 'form-control border-0 bg-white rounded-3 py-2',
                                'min' => 1
                            ]) ?>
                    </div>

                    <div class="col-md-3">
                        <?= $form->field($modelRoom, "[{$index}]monthly_payments")->textInput([
                                'class' => 'form-control border-0 bg-white rounded-3 py-2',
                                'placeholder' => 'Rent Amount'
                            ]) ?>
                    </div>
                </div>

                <button type="button"
                    class="remove-room btn btn-soft-rose btn-sm position-absolute top-0 end-0 m-3 rounded-circle"
                    style="width: 30px; height: 30px; padding: 0;">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
            <?php } ?>
        </div>
    </div>

    <?php DynamicFormWidget::end(); ?>

    <div class="form-group text-end mt-4">
        <?= Html::a('Cancel', ['view-units', 'id' => $property->slug], ['class' => 'btn btn-light rounded-pill px-4 me-2']) ?>
        <?= Html::submitButton('Save All Rooms', ['class' => 'btn btn-indalo rounded-pill px-5 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
// Script to handle sequential numbering on insert/delete
$this->registerJs("
    jQuery('.dynamicform_wrapper').on('afterInsert', function(e, item) {
        jQuery('.dynamicform_wrapper .room-number-badge').each(function(index) {
            jQuery(this).html(index + 1);
        });
    });

    jQuery('.dynamicform_wrapper').on('afterDelete', function(e) {
        jQuery('.dynamicform_wrapper .room-number-badge').each(function(index) {
            jQuery(this).html(index + 1);
        });
    });
");
?>