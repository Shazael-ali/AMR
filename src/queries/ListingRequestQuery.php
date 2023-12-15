<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\ListingRequest]].
 *
 * @see \app\models\ListingRequest
 */

class ListingRequestQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\ListingRequest[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\ListingRequest|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
