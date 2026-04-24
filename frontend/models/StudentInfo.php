<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use common\models\User;

class StudentInfo extends \yii\db\ActiveRecord
{
    // Scenarios for different stages of the student lifecycle
    const SCENARIO_SIGNUP = 'signup';
    const SCENARIO_APPLICATION = 'application';
    const SCENARIO_PROFILE_UPDATE = 'profile_update';

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
                'createdAtAttribute' => 'date_created',
                'updatedAtAttribute' => 'date_updated',
            ],
        ];
    }

    public static function tableName()
    {
        return 'student_info';
    }

    public function rules()
    {
        return [
            // --- 1. SIGNUP RULES ---
            [['user_id', 'phone'], 'required', 'on' => self::SCENARIO_SIGNUP],

            // --- 2. APPLICATION RULES ---
            [[
                'name', 'lastname', 'id_number', 'dob', 'gender', 'phone', 
                'address', 'institution', 'student_number', 'course', 
                'year_of_study', 'funding_type', 'next_of_kin_name', 'next_of_kin_cell'
            ], 'required', 'on' => self::SCENARIO_APPLICATION],

            [[
                'name', 'lastname', 'id_number', 'dob', 'gender', 'phone', 
                'address', 'next_of_kin_name', 'next_of_kin_cell'
            ], 'required', 'on' => self::SCENARIO_PROFILE_UPDATE],

            // --- 3. UNIQUENESS (Stays here) ---
            // Only validate uniqueness if the value actually changed (prevents errors on update)
            ['id_number', 'unique', 'when' => function($model) {
                return $model->isAttributeChanged('id_number');
            }, 'message' => 'This ID or Passport is already registered.'],
            
            ['phone', 'unique', 'when' => function($model) {
                return $model->isAttributeChanged('phone');
            }],

            // --- 4. DATA TYPES & CUSTOM VALIDATORS ---
            [['user_id'], 'integer'],
            [['address'], 'string'],
            [['name', 'lastname'], 'string', 'max' => 100], 
            [['id_number'], 'string', 'max' => 20],
            [['dob', 'gender', 'phone', 'institution', 'student_number', 'course', 'year_of_study', 'funding_type', 'bursary_name', 'next_of_kin_name', 'next_of_kin_cell'], 'string', 'max' => 255],

            ['id_number', 'filter', 'filter' => function($value) {
                return strtoupper(str_replace([' ', '-'], '', $value));
            }],
            ['id_number', 'validateIdOrPassport'],
            ['id_number', 'validateIdWithDob'],
            
            ['next_of_kin_cell', 'compare', 'compareAttribute' => 'phone', 'operator' => '!=', 'message' => 'Next of Kin number cannot be your own.'],
            [['date_created', 'date_updated'], 'safe'],
        ];
    }

    /**
     * Validates that the ID matches the Date of Birth
     */
    protected function luhnCheck($id)
    {
        $sum = 0;
        $shouldDouble = false;

        // Iterate backwards from the last digit to the first
        for ($i = strlen($id) - 1; $i >= 0; $i--) {
            $digit = (int)$id[$i];

            if ($shouldDouble) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $shouldDouble = !$shouldDouble; // Flip for next iteration
        }

        return ($sum % 10 === 0);
    }

    /**
     * Validates that the ID matches the Date of Birth.
     */
    public function validateIdWithDob($attribute, $params)
    {
        // 1. Only run if we have an ID and a DOB, and it's a 13-digit ID
        if (!empty($this->id_number) && !empty($this->dob) && strlen($this->id_number) === 13 && ctype_digit($this->id_number)) {
            
            // Extract the first 6 digits (YYMMDD)
            $idPart = substr($this->id_number, 0, 6);
            
            // Format the DatePicker value to match YYMMDD
            $dobPart = date('ymd', strtotime($this->dob));

            if ($idPart !== $dobPart) {
                $this->addError($attribute, "ID Number ($idPart...) doesn't match Date of Birth ($dobPart).");
            }
        }
    }

    /**
     * Hybrid validation for SA ID (strict) or Passport.
     */
    public function validateIdOrPassport($attribute, $params)
    {
        $value = strtoupper(trim($this->$attribute)); // Standardize
        if (empty($value)) return;

        // If it looks like an SA ID
        if (ctype_digit($value) && strlen($value) === 13) {
            if (!$this->luhnCheck($value)) {
                $this->addError($attribute, 'This SA ID failed the mathematical check. Please verify the digits.');
            }
            return;
        }

        // If it looks like a Passport (at least 6 chars, alphanumeric)
        if (preg_match('/^[A-Z0-9]{6,15}$/', $value)) {
            return;
        }

        $this->addError($attribute, 'Enter a valid 13-digit SA ID or a Passport number.');
    }

    public function validateApplicationLimit($attribute, $params)
    {
        // Only count active/pending applications
        $count = self::find()
            ->where(['user_id' => $this->user_id])
            ->andWhere(['!=', 'status', 'rejected']) // Don't count rejections
            ->count();

        if ($count >= 3) {
            $this->addError($attribute, 'You have reached the maximum limit of 3 applications.');
        }
    }

    public function attributeLabels()
    {
        return [
            'id_number' => 'Identity Number',
            'dob' => 'Date of Birth',
            'next_of_kin_name' => 'Next of Kin / Guardian',
            'next_of_kin_cell' => 'Guardian Cellphone',
            'funding_type' => 'Method of Funding',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}