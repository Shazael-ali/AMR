<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231030063249UpdatePixxiTable extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('pixxicrm','remote_id',$this->integer(20));

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M231030063249UpdatePixxiTable cannot be reverted.\n";

        return false;
    }
}