<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles adding columns to table `{{%wishlist_item}}`.
 */
class M231025104605AddStatusColumnToWishlistItemTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('wishlist_item', 'status', $this->enum('status', ['active', 'disabled']));
        $this->createRelations();

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "M231025104605AddStatusColumnToWishlistItemTable cannot be reverted.\n";

        return false;
    }
}
