<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231030064318UpdatePixxiTable2 extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('pixxicrm','remote_id',$this->bigInteger(20));

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M231030064318UpdatePixxiTable2 cannot be reverted.\n";

        return false;
    }
}