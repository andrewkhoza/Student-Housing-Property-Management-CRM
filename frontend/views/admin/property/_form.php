<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\UserInfo;
use kartik\widgets\Select2;
use kartik\widgets\FileInput;
use frontend\widgets\Alert;


$this->title = ($model->isNewRecord ? 'New Property' : 'Update ' . $model->name) . ' | ' . Yii::$app->params['siteName'];

/* @var $this yii\web\View */
/* @var $model app\models\Property */
/* @var $uploadModel app\models\PropertyImages (For the input field) */
/* @var $existingImages app\models\PropertyImages[] (For the preview display) */
/* @var $form yii\widgets\ActiveForm */

// --- 1. Prepare Gallery Previews (Existing Images) ---
$initialPreview = [];
$initialPreviewConfig = [];

if (!empty($existingImages)) {
    foreach ($existingImages as $img) {
        // Path matches the controller: uploads/property_other_images/{property_id}/{filename}
        $path = Yii::$app->request->baseUrl . '/uploads/property_other_images/' . $img->property_id . '/' . $img->image;
        $initialPreview[] = $path;
        $initialPreviewConfig[] = [
            'caption' => $img->image,
            'key' => $img->id,
            'url' => Url::to(['/admin/delete-image']), // Ensure you have this action for AJAX deletion
            'extra' => ['id' => $img->id] 
        ];
    }
}
?>
<div class="col-12" style="padding:0 20px;">
    <?= Alert::widget() ?>
</div>

<div class="property-form p-4 bg-white rounded-4 shadow-sm">

    <?php $form = ActiveForm::begin([
        'id' => 'residence-creation-form',
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold small text-muted mb-1'],
            'inputOptions' => ['class' => 'form-control border-0 bg-light rounded-3 py-2'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Basic Information
            </h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'name')->textInput(['placeholder' => 'e.g., Nelspruit Central Residence']) ?>
        </div>

        <div class="col-md-3 mb-3">
            <?= $form->field($model, 'type')->dropDownList([
                'residence' => 'Full Residence',
                'apartment_block' => 'Apartment Block',
                'house' => 'Private House',
                'commune' => 'Commune'
            ], ['prompt' => 'Select Type']) ?>
        </div>

        <div class="col-md-3 mb-3">
            <?= $form->field($model, 'status')->dropDownList([
                'active' => 'Active / Live',
                'inactive' => 'Inactive / Hidden',
                'maintenance' => 'Under Renovation'
            ]) ?>
        </div>

        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'description')->textarea(['rows' => 3, 'placeholder' => 'Brief overview of the property...']) ?>
        </div>

        <div class="col-lg-12 mt-4 mb-4">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Location Details</h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'address')->textInput(['placeholder' => 'Street Address']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'address1')->textInput(['placeholder' => 'Suburb / District (Optional)']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'city')->textInput(['placeholder' => 'e.g., Mbombela']) ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'province')->dropDownList([
                'Mpumalanga' => 'Mpumalanga',
                'Gauteng' => 'Gauteng',
                'Limpopo' => 'Limpopo',
                'North West' => 'North West',
                'Free State' => 'Free State',
                'KwaZulu-Natal' => 'KwaZulu-Natal',
                'Eastern Cape' => 'Eastern Cape',
                'Northern Cape' => 'Northern Cape',
                'Western Cape' => 'Western Cape',
            ], ['prompt' => 'Select Province']) ?>
        </div>

        <div class="col-md-2 mb-3">
            <?= $form->field($model, 'code')->textInput(['placeholder' => 'Postal Code']) ?>
        </div>

        <div class="col-md-2 mb-3">
            <?= $form->field($model, 'country')->textInput(['value' => 'South Africa']) ?>
        </div>

        <div class="col-lg-12 mt-4 mb-4">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Property Management
            </h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-6 mb-4">
            <?= $form->field($model, 'manager_id')
                ->label('Search Manager')
                ->widget(Select2::classname(), [
                    'data' => ArrayHelper::map(
                        UserInfo::find()
                            ->joinWith('user')
                            ->andWhere(['user.status' => 10])
                            ->andWhere(['user.role' => 20])
                            ->all(),    
                        'user_id',
                        function ($manager) {
                            return $manager->name . ' ' . $manager->lastname . ' (' . $manager->cell . ')';
                        }
                    ),
                    'options' => ['placeholder' => 'Search by Name, Surname or Cell...'],
                ]);
            ?>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <label class="form-label fw-bold">Main Cover Image</label>
                <?php 
                    // Prepare Cover Preview
                    $coverPreview = [];
                    $coverConfig = [];
                    if (!empty($model->image) && !$model->isNewRecord) {
                        $coverPreview = [Yii::$app->request->baseUrl . '/uploads/property_cover_images/' . $model->id . '/' . $model->image];
                        $coverConfig = [['caption' => $model->image, 'key' => 'cover']];
                    }

                    echo $form->field($model, 'image')->widget(FileInput::classname(), [
                        'options' => ['multiple' => false, 'accept' => 'image/*'],
                        'pluginOptions' => [
                            'showUpload' => false,
                            'showRemove' => false,
                            'overwriteInitial' => true, // Cover image IS overwritten if new one added
                            'initialPreviewAsData' => true,
                            'initialPreview' => $coverPreview,
                            'initialPreviewConfig' => $coverConfig,
                            'allowedFileExtensions' => ['jpg', 'jpeg', 'png'],
                            'maxFileSize' => 5000,
                        ]
                    ])->label(false); 
                ?>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <label class="form-label fw-bold">Property Gallery</label>
                <?php 
                    // Use $uploadModel here (passed from controller)
                    // Use 'image[]' so getInstances works
                    echo $form->field($uploadModel, 'image[]')->widget(FileInput::classname(), [
                        'options' => ['multiple' => true, 'accept' => 'image/*'],
                        'pluginOptions' => [
                            'showUpload' => false,
                            'showRemove' => true,
                            'overwriteInitial' => true, // CRITICAL: Don't remove existing db images when adding new ones
                            'initialPreviewAsData' => true,
                            'initialPreview' => $initialPreview, // Array of existing URLs
                            'initialPreviewConfig' => $initialPreviewConfig, // Array of config (delete urls)
                            'allowedFileExtensions' => ['jpg', 'jpeg', 'png'],
                            'maxFileSize' => 10000,
                            'msgPlaceholder' => 'Select files to add to gallery...',
                        ]
                    ])->label(false); 
                ?>
            </div>
        </div>
    </div>

    <div class="form-group mt-4 text-end pt-4 border-top">
        <?= Html::a('Cancel', ['manage-res'], ['class' => 'btn btn-light rounded-pill px-4 me-2']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create Residence Profile' : 'Update Profile', ['class' => 'btn btn-indalo rounded-pill px-5 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>