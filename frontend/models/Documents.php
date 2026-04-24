<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Documents extends \yii\db\ActiveRecord
{
    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    const TYPE_ID = 'id_document';
    const TYPE_RESIDENCE = 'proof_residence';
    const TYPE_FUNDING = 'funding_proof';
    const TYPE_PROOF = 'registration_proof';
    const TYPE_LEASE = 'signed_lease';

    /**
     * @var \yii\web\UploadedFile Virtual attribute for the file input widget
     */
    public $attachment; 

    public static function tableName()
    {
        return 'documents';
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
            // 1. Required Fields
            [['user_id', 'type', 'file_path', 'file_name'], 'required'],

            // 2. Integers
            [['user_id', 'application_id'], 'integer'],

            // 3. Text Areas / Status
            [['status', 'admin_notes'], 'string'],
            ['status', 'default', 'value' => self::STATUS_PENDING],

            // 4. String Lengths
            [['type', 'file_path', 'file_name'], 'string', 'max' => 255],

            // 5. UPLOAD VALIDATION (Virtual Attribute)
            [['attachment'], 'file', 
                'skipOnEmpty' => true,
                'extensions' => 'pdf, jpg, jpeg, png', 
                'mimeTypes' => ['image/jpeg', 'image/png', 'application/pdf'],
                'maxSize' => 1024 * 1024 * 5, // 5MB
                'checkExtensionByMimeType' => true,
            ],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'user_id']);
    }

    public function getApplication()
    {
        return $this->hasOne(Applications::class, ['id' => 'application_id']);
    }

    // --- MISSING METHOD ADDED HERE ---
    public static function getTypeLabels()
    {
        return [
            self::TYPE_ID => 'ID / Passport Copy',
            self::TYPE_RESIDENCE => 'Proof of Residence',
            self::TYPE_FUNDING => 'Proof of Funding',
            self::TYPE_LEASE => 'Signed Lease Agreement',
            self::TYPE_PROOF => 'Proof of Registration'
        ];
    }
}