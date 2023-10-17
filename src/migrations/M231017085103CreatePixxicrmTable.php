<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M231017085103CreatePixxicrmTable extends Migration
{

    public function safeUp()
    {
        $this->createTable('{{%pixxicrm}}', [
            'id' => $this->primaryKey(),
            'remote_id' => $this->integer()->unique(),
            'content_id' => $this->foreignKey('pixxicrm.content_id', 'content.id'),
        ]);
        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M231017085103CreatePixxicrmTable cannot be reverted.\n";

        return false;
    }
}
