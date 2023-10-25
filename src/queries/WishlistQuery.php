<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\Wishlist]].
 *
 * @see \app\models\Wishlist
 */

class WishlistQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\Wishlist[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\Wishlist|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
