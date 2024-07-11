<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%newsletter}}".
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $subject
 * @property string|null $template
 * @property string|null $message
 * @property string|null $status
 * @property int $created_at
 * @property int $updated_at
 */
class Newsletter extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%newsletter}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['message', 'status'], 'string'],
            [['title', 'subject', 'template'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'subject' => 'Subject',
            'template' => 'Template',
            'message' => 'Message',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\NewsletterQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\NewsletterQuery(get_called_class());
    }
}
