<?php

namespace app\models;

use DateTime;
use DateTimeZone;
use Yii;

/**
 * This is the model class for table "{{%booking}}".
 *
 * @property int $id
 * @property int|null $client_id
 * @property int|null $property_id
 * @property string $day
 * @property string $from
 * @property string $to
 * @property string|null $status
 * @property string|null $type
 * @property int $created_at
 * @property int $updated_at
 * 
 * @property Content $property
 * @property Client $client

 */
class Booking extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%booking}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['from', 'to', 'day', 'status'], 'string', 'max' => 255],
            [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'client_id' => 'Client ID',
            'property_id' => 'Property ID',
            'day' => 'Day',
            'from' => 'From',
            'to' => 'To',
            'status' => 'Status',
            'type' => 'Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }


    public function beforeSave($insert)
    {
        $from = new DateTime($this->from, new DateTimeZone(timeZone()));
        $to = new DateTime($this->to, new DateTimeZone(timeZone()));
        $targetTimeZone = new DateTimeZone('UTC');
        $this->from = $from->setTimezone($targetTimeZone)->format('H:i');
        $this->to = $to->setTimezone($targetTimeZone)->format('H:i');
    
        return parent::beforeSave($insert);
    }
    

    public function afterFind()
    {
        $targetTimeZone = new DateTimeZone('UTC');
        $from = new DateTime($this->from, $targetTimeZone);
        $to = new DateTime($this->to, $targetTimeZone);
        
        $originalTimeZone = new DateTimeZone(timeZone());
        $from->setTimezone($originalTimeZone);
        $to->setTimezone($originalTimeZone);
        
        $this->from = $from->format('H:i');
        $this->to = $to->format('H:i');
        
        parent::afterFind();
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProperty()
    {
        return $this->hasOne(Content::class, ['id' => 'property_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, ['id' => 'client_id']);
    }


    /**
     * {@inheritdoc}
     * @return \app\queries\BookingQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\BookingQuery(get_called_class());
    }
    public function extraFields()
    {
        return ['client', 'property'];
    }
}
