<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%email_sent}}".
 *
 * @property int $id
 * @property int|null $newsletter_id
 * @property int|null $subscriber_id
 * @property string|null $date_sent
 * @property int $created_at
 * @property int $updated_at
 */
class EmailSent extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%email_sent}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['newsletter_id', 'subscriber_id', 'created_at', 'updated_at'], 'integer'],
            [['title', 'email'], 'string'],
            [['date_sent'], 'safe'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'newsletter_id' => 'Newsletter ID',
            'title' => 'Title',
            'subscriber_id' => 'Subscriber ID',
            'email' => 'Email',
            'date_sent' => 'Date Sent',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubscriber()
    {
        return $this->hasOne(Subscriber::class, ['id' => 'subscriber_id']);
    }

    public function getNewsletter()
    {
        return $this->hasOne(Newsletter::class, ['id' => 'newsletter_id']);
    }
    /**
     * {@inheritdoc}
     * @return \app\queries\EmailSentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\EmailSentQuery(get_called_class());
    }
}
