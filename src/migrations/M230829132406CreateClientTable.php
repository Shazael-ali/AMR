<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles the creation of table `{{%client}}`.
 */
class M230829132406CreateClientTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->alterColumn(
            'user',
            'type',
            $this->enum('type', ['developer', 'master', 'admin', 'client'])
        );
        $this->createTable('client', [
            'id' => $this->foreignKey('admin.id', 'user.id', type: 'manualPrimaryKey'),
            'name' => $this->string(),
            'email' => $this->string()->unique(),
            'phone' => $this->string(),
        ]);

        $this->createRelations();

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "M230829132406CreateClientTable cannot be reverted.\n";

        return false;
    }
}
