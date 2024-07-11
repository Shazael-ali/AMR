<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

/**
 * Handles the creation of table `{{%email_sent}}`.
 */
class M240710132312CreateEmailSentTable extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%email_sent}}', [
            'id' => $this->primaryKey(),
            'newsletter_id' => $this->foreignKey('email_sent.newsletter_id', 'newsletter.id'),
            'title' => $this->string()->null(),
            'subscriber_id' => $this->foreignKey('email_sent.subscriber_id', 'subscriber.id'),
            'email' => $this->string()->null(),
            'date_sent' => $this->date()->null()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%email_sent}}');
    }
}
