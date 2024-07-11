<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles the creation of table `{{%Newsletter}}`.
 */
class M240710063906CreateNewsletterTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%newsletter}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->null(),
            'subject' => $this->string()->null(),
            'template' => $this->string()->null(),
            'message' => $this->longText(),
            'schedule_date' => $this->date()->null(),
            'status' => $this->enum('status', ['activated', 'pending', 'sent', 'deleted']),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%newsletter}}');
    }
}
