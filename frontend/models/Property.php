<?php

namespace app\models;

use Yii;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "property".
 *
 * @property int $id
 * @property int $manager_id
 * @property string $name
 * @property string $description
 * @property string $type
 * @property string $status
 * @property string $address
 * @property string|null $address1
 * @property string $city
 * @property string $province
 * @property string $code
 * @property string $country
 * @property string $image
 * @property string $slug
 * @property string $created_at
 * @property string $updated_at
 */
class Property extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'property';
    }

    public function behaviors()
    {
        return [
            // Automatically creates a URL-friendly slug from the 'name' attribute
            [
                'class' => SluggableBehavior::class,
                'attribute' => 'name',
                'ensureUnique' => true,
                'immutable' => true,
            ],
            // Automatically handles created_at and updated_at
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['address1'], 'default', 'value' => null],
            // Removed slug, created_at, and updated_at from required as behaviors handle them
            [['manager_id', 'name', 'description', 'type', 'status', 'address', 'city', 'province', 'code', 'country'], 'required'],
            [['manager_id'], 'integer'],
            [['name', 'type', 'status', 'address', 'address1', 'city', 'province', 'code', 'country', 'image'], 'string', 'max' => 255],
            [['description'], 'string', 'max' => 2048],
            // image can be null during initial load before file upload
            [['image'], 'safe'], 
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'manager_id' => 'Manager ID',
            'name' => 'Name',
            'description' => 'Description',
            'type' => 'Type',
            'status' => 'Status',
            'address' => 'Address',
            'address1' => 'Address1',
            'city' => 'City',
            'province' => 'Province',
            'code' => 'Code',
            'country' => 'Country',
            'image' => 'Image',
            'slug' => 'Slug',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

}