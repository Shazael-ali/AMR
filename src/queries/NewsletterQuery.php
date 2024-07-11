<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\Newsletter]].
 *
 * @see \app\models\Newsletter
 */

class NewsletterQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\Newsletter[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\Newsletter|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * filter status by custom value
     * @param \app\enums\NewsletterStatus $value filter by status or list of status
     * @return NewsletterQuery
     */
    public function status(\app\enums\NewsletterStatus $value)
    {
        $this->andWhere(['status' => $value?->value ?? $value->name]);
        return $this;
    }
}
