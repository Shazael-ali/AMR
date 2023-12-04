<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\SController;
use app\models\WishlistItem;


class WishlistController extends SController
{

    protected $optional = ['add-to-wishlist'];

    public function actionAddToWishlist()
    {
        $id = post('id');
        $authHeader = request()->getHeaders()->get('Authorization');
        if (isAuth() && $authHeader) {
            $client = identity()->id;
            $wishlist = getWishlist($client);

            $wishlistItem = WishlistItem::find()->where(['wishlist_id' => $wishlist->id, 'content_id' => $id])->one();
            if (!$wishlistItem) {
                $wishlistItem = new WishlistItem();
                $wishlistItem->wishlist_id = $wishlist->id;
                $wishlistItem->content_id = $id;
                $wishlistItem->status = 'active';
            } else {
                if ($wishlistItem->status == 'active') {
                    $wishlistItem->status = 'disabled';
                } else {
                    $wishlistItem->status = 'active';
                }
            }
            if (!$wishlistItem->save()) {
                return print_r($wishlistItem->errors);
            } else {
                return $wishlistItem->status == 'active' ? 1 : 0;
            }
        } else {
            return -1;
        }
    }
}
