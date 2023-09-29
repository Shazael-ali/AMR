<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\Request]].
 *
 * @see \app\models\Request
 */

class RequestQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\Request[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\Request|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
