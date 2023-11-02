<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231102074623UpdateBookingTable extends Migration
{
    public function safeUp()
    {
        $this->addColumn('booking','type', $this->enum('type',['on-site','video-call']));

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M231102074623UpdateBookingTable cannot be reverted.\n";

        return false;
    }
}