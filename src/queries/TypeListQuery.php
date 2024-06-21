<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\TypeList]].
 *
 * @see \app\models\TypeList
 */

class TypeListQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\TypeList[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\TypeList|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
