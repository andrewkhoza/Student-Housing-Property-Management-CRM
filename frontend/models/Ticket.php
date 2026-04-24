<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ticket".
 *
 * @property int $id
 * @property int $user_id
 * @property string $category
 * @property string $subject
 * @property string $body
 * @property string $verify
 */
class Ticket extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ticket';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'category', 'subject', 'body', 'verify'], 'required'],
            [['user_id'], 'integer'],
            [['category', 'verify'], 'string', 'max' => 255],
            [['subject'], 'string', 'max' => 512],
            [['body'], 'string', 'max' => 2048],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'category' => 'Category',
            'subject' => 'Subject',
            'body' => 'Body',
            'verify' => 'Verify',
        ];
    }

}
