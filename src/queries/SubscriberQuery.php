<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\Subscriber]].
 *
 * @see \app\models\Subscriber
 */

class SubscriberQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\Subscriber[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\Subscriber|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
