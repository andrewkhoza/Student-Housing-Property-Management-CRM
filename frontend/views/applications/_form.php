<?php
use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Property;
use kartik\widgets\Select2;
use kartik\date\DatePicker;
use yii\widgets\MaskedInput;

/* @var $this yii\web\View */
/* @var $model app\models\Applications */
/* @var $studentModel app\models\StudentInfo */
/* @var $currentYear int */

?>

<div class="application-form p-4 bg-white rounded-4 shadow-sm">

    <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4">
        <div class="d-flex">
            <div class="me-3">
                <i class="fas fa-info-circle fa-2x"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Application for <?= $currentYear ?> Intake</h6>
                <p class="mb-0 small">Please select your preferred residence below. You may choose up to 3 options. If
                    your first choice is full, we will automatically consider your second choice.</p>
            </div>
        </div>
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'rental-application-form',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'fw-bold small text-muted mb-1'],
            'inputOptions' => ['class' => 'form-control border-0 bg-light rounded-3 py-2'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <div class="row mb-4">
        <div class="col-lg-12 mb-3">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                1. Residence Preferences
            </h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'choice_1')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Property::find()->where(['status' => 'active'])->all(), 'id', 'name'),
                'options' => ['placeholder' => 'Select your primary residence preference...'],
                'pluginOptions' => ['allowClear' => true],
            ])->label('1st Choice (Primary Residence)') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'choice_2')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Property::find()->where(['status' => 'active'])->all(), 'id', 'name'),
                'options' => ['placeholder' => 'Select a backup option (Optional)'],
                'pluginOptions' => ['allowClear' => true],
            ])->label('2nd Choice (Backup)') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'choice_3')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Property::find()->where(['status' => 'active'])->all(), 'id', 'name'),
                'options' => ['placeholder' => 'Select a final backup (Optional)'],
                'pluginOptions' => ['allowClear' => true],
            ])->label('3rd Choice (Backup)') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'lease_period')->dropDownList([
                12 => '12 Months (Full Year)',
                10 => '10 Months (Academic Year)',
                6 => '6 Months (Semester 1)',
            ], ['class' => 'form-select border-0 bg-light rounded-3 py-2']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'type')->dropDownList([
                'Sharing' => 'Sharing Room (2 Students)',
                'Single' => 'Single Room',
            ], ['prompt' => 'Select Room Type Preference', 'class' => 'form-select border-0 bg-light rounded-3 py-2']) ?>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-12 mb-3">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                2. Student Profile
            </h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'name')->textInput(['placeholder' => 'Name']) ?>
        </div>
        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'lastname')->textInput(['placeholder' => 'Lastname']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'id_number')->textInput([
                'placeholder' => 'SA ID (13 digits) or Passport Number',
                'maxlength' => 15,
                'style' => 'text-transform: uppercase',
            ])->label('Identity Document Number') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'dob')->widget(DatePicker::classname(), [
                'options' => ['placeholder' => 'Select birth date ...'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'endDate' => '-16y',
                    'todayHighlight' => false,
                    'orientation' => 'bottom left',
                ]
            ])->label('Date of Birth') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'gender')->dropDownList([
                'Female' => 'Female', 
                'Male' => 'Male', 
            ], ['prompt' => 'Select Gender', 'class' => 'form-select border-0 bg-light rounded-3 py-2']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'phone')->widget(MaskedInput::classname(), [
                'mask' => '999 999 9999',
                'options' => [
                    'class' => 'form-control border-0 bg-light rounded-3 py-2',
                    'placeholder' => '071 123 4567',
                ],
            ])->label('Cell Number') ?>
        </div>

        <div class="col-md-12 mb-3">
            <?= $form->field($studentModel, 'address')->textarea(['rows' => 2, 'placeholder' => 'Your home physical address (for lease purposes)']) ?>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-12 mb-3">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                3. Academic & Funding
            </h5>
            <hr class="mt-0 opacity-10">
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'institution')->textInput(['placeholder' => 'e.g., University of Mpumalanga']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'student_number')->textInput(['placeholder' => 'Student No.', 'type'=>'number']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'course')->textInput(['placeholder' => 'e.g., B.Com Accounting']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'year_of_study')->dropDownList([
                '1st Year' => '1st Year',
                '2nd Year' => '2nd Year',
                '3rd Year' => '3rd Year',
                'Honours' => 'Honours / Postgrad',
            ], ['prompt' => 'Select Year Of Study', 'class' => 'form-select border-0 bg-light rounded-3 py-2']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'funding_type')->dropDownList([
                'NSFAS' => 'NSFAS',
                'Bursary' => 'Private Bursary',
                'Cash' => 'Self / Parent Funded',
                'Loan' => 'Student Loan',
            ], [
                'prompt' => 'Select Funding Method', 
                'class' => 'form-select border-0 bg-light rounded-3 py-2',
                'onchange' => '
                    if(this.value == "Bursary") { $(".field-studentinfo-bursary_name").show(); } 
                    else { $(".field-studentinfo-bursary_name").hide(); }
                '
            ]) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'bursary_name')->textInput(['placeholder' => 'Name of Bursary (if applicable)']) ?>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-12 mb-3">
            <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                4. Next of Kin / Guardian
            </h5>
            <hr class="mt-0 opacity-10">
        </div>
        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'next_of_kin_name')->textInput(['placeholder' => 'Parent / Guardian Name']) ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($studentModel, 'next_of_kin_cell')->textInput(['placeholder' => 'Parent Contact Number']) ?>
        </div>

        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'notes')->textarea([
                'rows' => 3, 
                'placeholder' => 'Any special requests? (e.g., ground floor preference, dietary requirements)'
            ])->label('Additional Notes') ?>
        </div>
    </div>

    <div class="form-group mt-4 text-end pt-4 border-top">
        <?= Html::a('Cancel', ['status'], ['class' => 'btn btn-light rounded-pill px-4 me-2']) ?>
        <?= Html::submitButton('Submit Application', ['class' => 'btn btn-indalo rounded-pill px-5 shadow-sm']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>