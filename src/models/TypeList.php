<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%type_list}}".
 *
 * @property int $id
 * @property string|null $type
 * @property string|null $label
 * @property string|null $value
 * @property string|null $status
 * @property int $created_at
 * @property int $updated_at
 *
 */
class TypeList extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%type_list}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'label', 'value'], 'string', 'max' => 255],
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
            'type' => 'Type',
            'label' => 'Label',
            'value' => 'Value',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\TypeListQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\TypeListQuery(get_called_class());
    }
}
