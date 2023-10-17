<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%pixxicrm}}".
 *
 * @property int $id
 * @property int|null $remote_id
 * @property int|null $content_id
 * @property int $created_at
 * @property int $updated_at
 * @property Content $content
 */
class Pixxicrm extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%pixxicrm}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'remote_id'], 'unique', 'targetAttribute' => ['content_id'], 'skipOnEmpty' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'remote_id' => 'Remote ID',
            'content_id' => 'Content ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContent()
    {
        return $this->hasOne(Content::class, ['id' => 'content_id']);
    }


    /**
     * {@inheritdoc}
     * @return \app\queries\PixxicrmQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\PixxicrmQuery(get_called_class());
    }
}
