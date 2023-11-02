<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231102080516UpdateBookingTable extends Migration
{
    public function safeUp()
    {
        $this->createIndexForeignKey('booking.client_id','client.id');

        return true;
    }

    public function safeDown()
    {
        echo "M231102080516UpdateBookingTable cannot be reverted.\n";

        return false;
    }
}