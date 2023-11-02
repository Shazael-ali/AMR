<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231102075746UpdateBookingTable extends Migration
{
    public function safeUp()
    {

        $this->createIndexForeignKey('booking.property_id','content.id');

        return true;
    }

    public function safeDown()
    {
        echo "M231102075746UpdateBookingTable cannot be reverted.\n";

        return false;
    }
}