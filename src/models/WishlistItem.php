<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%wishlist}}".
 *
 * @property int $id
 * @property int|null $wishlist_id
 * @property int|null $content_id
 * @property int $created_at
 * @property int $updated_at
 * @property Content $content
 * @property Wishlist $wishlist
 */
class WishlistItem extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%wishlist_item}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['wishlist_id'], 'unique', 'targetAttribute' => ['content_id', 'wishlist_id'], 'skipOnEmpty' => true],
            [['wishlist_id', 'content_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'wishlist_id' => 'Wishlist ID',
            'content_id' => 'Content ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWishlist()
    {
        return $this->hasOne(Wishlist::class, ['id' => 'wishlist_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContent()
    {
        return $this->hasOne(Content::class, ['id' => 'content_id']);
    }

    /**
   
    /**
     * {@inheritdoc}
     * @return \app\queries\WishlistItemQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\WishlistItemQuery(get_called_class());
    }
}
