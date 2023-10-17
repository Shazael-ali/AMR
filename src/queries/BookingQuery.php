<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\Booking]].
 *
 * @see \app\models\Booking
 */

class BookingQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\Booking[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\Booking|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
