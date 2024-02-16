<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%listing_request}}".
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $phone
 * @property string|null $type
 * @property string $property_type
 * @property string $property_address
 * @property string|null $status
 * @property int $created_at
 * @property int $updated_at
 *
 */
class ListingRequest extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%listing_request}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name', 'last_name', 'phone', 'email', 'type', 'property_type'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 255]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'type' => 'Type',
            '$property_type' => 'Property Type',
            'property_address' => 'Property Address',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\ListingRequestQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\ListingRequestQuery(get_called_class());
    }
}
