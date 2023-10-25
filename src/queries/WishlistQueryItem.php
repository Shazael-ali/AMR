<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\WishlistItem]].
 *
 * @see \app\models\WishlistItem
 */

class WishlistItemQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\WishlistItem[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\WishlistItem|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
