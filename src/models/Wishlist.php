<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%wishlist}}".
 *
 * @property int $id
 * @property int|null $client_id
 * @property int $created_at
 * @property int $updated_at
 * @property Client[] $client
 * @property WishlistItem[] $items
 */
class Wishlist extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%wishlist}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'client_id'], 'unique', 'targetAttribute' => ['client_id'], 'skipOnEmpty' => true],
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
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, ['id' => 'client_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        return $this->hasMany(WishlistItem::class, ['wishlist_id' => 'id'])->where(['status' => 'active']);
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\WishlistQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\WishlistQuery(get_called_class());
    }
}
