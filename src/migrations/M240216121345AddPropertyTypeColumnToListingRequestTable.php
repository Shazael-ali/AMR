<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles adding columns to table `{{%listing_request}}`.
 */
class M240216121345AddPropertyTypeColumnToListingRequestTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%listing_request}}', 'property_type', $this->string()->after('type'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
    }
}
