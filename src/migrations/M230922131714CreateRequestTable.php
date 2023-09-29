<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles the creation of table `{{%request}}`.
 */
class M230922131714CreateRequestTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%request}}', [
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
        echo "M230922131714CreateRequestTable cannot be reverted.\n";

        return false;
    }
}
