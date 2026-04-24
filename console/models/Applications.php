<?php

namespace console\models;

use Yii;
use yii\db\Expression;
use yii\behaviors\TimestampBehavior;

class Applications extends \yii\db\ActiveRecord
{
    const STATUS_PENDING = 'pending';
    const STATUS_REVIEW = 'under_review';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CANCELLED = 'cancelled';

    public static function tableName()
    {
        return 'applications';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'date_created',
                'updatedAtAttribute' => 'date_updated',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            // 1. Defaults
            [['unit_cluster_id', 'room_id', 'choice_2', 'choice_3', 'allocated_id'], 'default', 'value' => null],
            ['status', 'default', 'value' => self::STATUS_PENDING],
            
            // 2. Required Fields (Added academic_year)
            [['user_id', 'choice_1', 'type', 'lease_period', 'academic_year'], 'required'],
            [['user_id', 'choice_1', 'choice_2', 'choice_3', 'allocated_id', 'unit_cluster_id', 'room_id', 'lease_period'], 'integer'],
            
            // 3. Integer Validation for Year (e.g., 2026)
            [['academic_year'], 'integer', 'min' => 2024, 'max' => 2030], 

            // 4. THE CRITICAL FIX: Composite Unique Constraint
            // This says: "A user can appear multiple times in the table, but only ONCE per academic_year"
            [['user_id', 'academic_year'], 'unique', 'targetAttribute' => ['user_id', 'academic_year'], 
                'message' => 'You have already submitted an application for this academic year.'
            ],

            // 5. Preference Logic
            ['choice_2', 'compare', 'compareAttribute' => 'choice_1', 'operator' => '!=', 'message' => 'Second choice must be different from the first.'],
            ['choice_3', 'compare', 'compareAttribute' => 'choice_2', 'operator' => '!=', 'message' => 'Third choice must be different from the second.'],
            ['choice_3', 'compare', 'compareAttribute' => 'choice_1', 'operator' => '!=', 'message' => 'Third choice must be different from the first.'],

            [['notes'], 'string'],
            [['type', 'status'], 'string', 'max' => 255],
            [['date_created', 'date_updated'], 'safe'],
        ];
    }

    /* --- Relations --- */

    public function getUser()
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'user_id']);
    }

    public function getStudentInfo(){
        return $this->hasOne(\app\models\StudentInfo::class, ['user_id' => 'user_id']);

    }

    // Individual relations for each preference
    public function getProperty1() { return $this->hasOne(Property::class, ['id' => 'choice_1']); }
    public function getProperty2() { return $this->hasOne(Property::class, ['id' => 'choice_2']); }
    public function getProperty3() { return $this->hasOne(Property::class, ['id' => 'choice_3']); }
    
    // Note: I updated this relation name to match your DB column 'allocated_id'
    public function getAllocatedProperty() { return $this->hasOne(Property::class, ['id' => 'allocated_id']); }

    public function getUnitCluster()
    {
        return $this->hasOne(UnitCluster::class, ['id' => 'unit_cluster_id']);
    }

    public function getRoom()
    {
        return $this->hasOne(Rooms::class, ['id' => 'room_id']);
    }

    public function attributeLabels()
    {
        return [
            'choice_1' => 'First Choice Residence',
            'choice_2' => 'Second Choice (Optional)',
            'choice_3' => 'Third Choice (Optional)',
            'allocated_id' => 'Final Allocated Residence',
            'type' => 'Room Type (Single/Sharing)',
            'lease_period' => 'Lease Duration (Months)',
            'academic_year' => 'Academic Intake Year',
        ];
    }
}