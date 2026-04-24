<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "student_info".
 *
 * @property int $id
 * @property int $user_id
 * @property string $id_number
 * @property string $dob
 * @property string $gender
 * @property string $phone
 * @property string $address
 * @property string $institution
 * @property string $student_number
 * @property string $course
 * @property string $year_of_study
 * @property string $funding_type
 * @property string $bursary_name
 * @property string $next_of_kin_name
 * @property string $next_of_kin_cell
 * @property string $date_created
 * @property string $date_updated
 */
class Student extends \yii\db\ActiveRecord
{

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


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student_info';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // FIX: Only require 'phone' during signup. The rest are optional initially.
            [['user_id', 'name','lastname','phone','id_number', 'dob', 'gender', 'institution', 'student_number', 'course', 'year_of_study', 'funding_type', 'bursary_name', 'next_of_kin_name', 'next_of_kin_cell', 'date_created', 'date_updated'], 'required'],
            [['user_id'], 'integer'],
            [['address'], 'string'],
            [['id_number'], 'string', 'max' => 20],
            [['dob', 'gender', 'phone', 'institution', 'student_number', 'course', 'year_of_study', 'funding_type', 'bursary_name', 'next_of_kin_name', 'next_of_kin_cell'], 'string', 'max' => 255],
            
            ['id_number', 'validateIdWithDob'],
            [['id_number'], 'validateIdOrPassport'],
        ];
    }

    public function validateIdWithDob($attribute, $params)
    {
        // 1. Safety Check: Ensure both fields have values
        if (empty($this->id_number) || empty($this->dob)) {
            return;
        }

        // 2. Conditional Logic: ONLY validate if it looks like an SA ID (13 Digits)
        // If it's a Passport (alphanumeric or short), we skip this check.
        if (ctype_digit($this->id_number) && strlen($this->id_number) === 13) {
            
            // Extract YYMMDD from ID
            $idDate = substr($this->id_number, 0, 6);
            
            // Convert Kartik DatePicker format (YYYY-MM-DD) to YYMMDD
            $dobDate = date('ymd', strtotime($this->dob));

            if ($idDate !== $dobDate) {
                $this->addError($attribute, 'The ID Number does not match the Date of Birth.');
                $this->addError('dob', 'Date of Birth must match the ID Number.');
            }
        }
    }

    /**
     * Validates format: Either SA ID or Passport
     */
    public function validateIdOrPassport($attribute, $params)
    {
        $value = $this->$attribute;

        // CASE 1: SA ID (13 Digits)
        if (ctype_digit($value) && strlen($value) === 13) {
            if (!$this->luhnCheck($value)) {
                $this->addError($attribute, 'Invalid South African ID Number (Checksum failed).');
            }
            return;
        }

        // CASE 2: Passport (Alphanumeric, 6-12 chars)
        if (preg_match('/^[A-Z0-9]{6,12}$/i', $value)) {
            return;
        }

        $this->addError($attribute, 'Please enter a valid 13-digit SA ID or Passport Number.');
    }

    /**
     * Luhn Algorithm for SA ID Checksum
     */
    protected function luhnCheck($number)
    {
        $checksum = 0;
        $cardDigits = str_split($number);
        $reverse = array_reverse($cardDigits);

        foreach ($reverse as $i => $digit) {
            if ($i % 2 == 1) {
                $digit *= 2;
                if ($digit > 9) $digit -= 9;
            }
            $checksum += $digit;
        }

        return ($checksum % 10 === 0);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'id_number' => 'Id Number',
            'dob' => 'Dob',
            'gender' => 'Gender',
            'phone' => 'Phone',
            'address' => 'Address',
            'institution' => 'Institution',
            'student_number' => 'Student Number',
            'course' => 'Course',
            'year_of_study' => 'Year Of Study',
            'funding_type' => 'Funding Type',
            'bursary_name' => 'Bursary Name',
            'next_of_kin_name' => 'Next Of Kin Name',
            'next_of_kin_cell' => 'Next Of Kin Cell',
            'date_created' => 'Date Created',
            'date_updated' => 'Date Updated',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}