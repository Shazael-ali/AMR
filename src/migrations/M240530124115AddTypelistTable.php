<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M240530124115AddTypelistTable extends Migration
{
    public function safeUp()
    {
        $this->createTable("type_list", [
            'id' => $this->primaryKey(),
            'type' => $this->string()->null(),
            'label' => $this->string()->null(),
            'value' => $this->string()->null(),
            'status' => $this->enum('status', ['accepted', 'pending', 'rejected', 'deleted']),
        ]);

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M240530124115AddTypelistTable cannot be reverted.\n";

        return false;
    }
}
