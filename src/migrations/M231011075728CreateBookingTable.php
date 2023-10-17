<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles the creation of table `{{%bookink}}`.
 */
class M231011075728CreateBookingTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%booking}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer(),
            'property_id' => $this->integer(),
            'day'=>$this->date(),
            'from' => $this->string(),
            'to' => $this->string(),
            'status' => $this->enum('status', ['available', 'reserved', 'done', 'deleted']),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "M231011075728CreateBookingTable cannot be reverted.\n";

        return false;    }
}
