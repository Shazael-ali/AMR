<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231025074916CreateWhishlistAndWishlistItemTables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%wishlist}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->foreignKey('wishlist.client_id', 'client.id'),
        ]);

        $this->createTable('{{%wishlist_item}}', [
            'id' => $this->primaryKey(),
            'wishlist_id' => $this->foreignKey('wishlist_item.wishlist_id', 'wishlist.id'),
            'content_id' => $this->foreignKey('wishlist_item.content_id', 'content.id'),
        ]);


        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M231025074916CreateWhishlistAndWishlistItemTables cannot be reverted.\n";

        return false;
    }
}
