<?php

namespace app\queries;

/**
* This is the ActiveQuery class for [[\app\models\EmailSent]].
*
* @see \app\models\EmailSent
*/

class EmailSentQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
    * {@inheritdoc}
    * @return \app\models\EmailSent[]|array
    */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
    * {@inheritdoc}
    * @return \app\models\EmailSent|array|null
    */
    public function one($db = null)
    {
        return parent::one($db);
    }

    
}