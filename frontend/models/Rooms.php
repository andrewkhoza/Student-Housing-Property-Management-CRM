<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rooms".
 *
 * @property int $id
 * @property int $unit_cluster_id
 * @property string $room_number
 * @property string $type
 * @property string $max_occupants
 * @property string $current_occupants
 * @property string $monthly_payments
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 */
class Rooms extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rooms';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['unit_cluster_id', 'room_number', 'type', 'max_occupants', 'current_occupants', 'monthly_payments', 'status', 'created_at', 'updated_at'], 'required'],
            [['unit_cluster_id','max_occupants', 'current_occupants', 'monthly_payments',], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['room_number', 'type', 'status'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'unit_cluster_id' => 'Unit Cluster ID',
            'room_number' => 'Room Number',
            'type' => 'Type',
            'max_occupants' => 'Max Occupants',
            'current_occupants' => 'Current Occupants',
            'monthly_payments' => 'Monthly Payments',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

}