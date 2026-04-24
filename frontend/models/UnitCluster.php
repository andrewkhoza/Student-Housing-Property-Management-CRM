<?php

namespace app\models;

use Yii;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "unit_cluster".
 *
 * @property int $id
 * @property int $property_id
 * @property string $name
 * @property string $gender
 * @property string $status
 * @property int $communal_kitchen
 * @property int $communal_lounge
 * @property string $slug
 * @property string $created_at
 * @property string $updated_at
 */
class UnitCluster extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'unit_cluster';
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
            [['property_id', 'name', 'gender', 'status', 'communal_kitchen', 'communal_lounge'], 'required'],
            [['property_id', 'communal_kitchen', 'communal_lounge'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'gender', 'status'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 512],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'property_id' => 'Property ID',
            'name' => 'Name',
            'gender' => 'Gender',
            'status' => 'Status',
            'communal_kitchen' => 'Communal Kitchen',
            'communal_lounge' => 'Communal Lounge',
            'slug' => 'Slug',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

}