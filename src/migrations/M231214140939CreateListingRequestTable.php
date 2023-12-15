<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles the creation of table `{{%listing_request}}`.
 */
class M231214140939CreateListingRequestTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%listing_request}}', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string(),
            'last_name' => $this->string(),
            'email' => $this->string(),
            'phone' => $this->string(),
            'type' => $this->enum('type', ['sale', 'rent']),
            'property_address' => $this->string(),
            'status' => $this->enum('status', ['accepted', 'pending', 'rejected', 'deleted']),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%listing_request}}');
    }
}
