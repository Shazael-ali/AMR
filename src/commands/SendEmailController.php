<?php

namespace app\commands;

use app\models\Booking;
use app\models\EmailSent;
use app\models\Newsletter;
use app\models\Subscriber;
use yii\console\Controller;
use yii\db\Expression;
use yii\helpers\Console;

class SendEmailController extends Controller
{
    public function actionSend()
    {
        $date = date('Y-m-d');
        $newsletter = Newsletter::find()->where(['like', 'schedule_date', $date])->andWhere(['like', 'status', 'activated'])->one();
        if ($newsletter) {
            $users = Subscriber::find()->where(['like', 'status', 'activated'])->all();
            if ($users) {
                foreach ($users as $user) {


                    $subject = $newsletter['subject'];
                    $message = mailer()->compose([
                        'html' => '@resources/mail/newsletter/email.php',
                    ], ['data' => $newsletter])

                        ->setTo([$user['email']])
                        ->setFrom([param('sch_senderEmail') => param('sch_senderFromName')])
                        ->setSubject($subject);
                    $message->send();

                    // save email sent records
                    $sent = new EmailSent();
                    $sent->newsletter_id = $newsletter['id'];
                    $sent->subscriber_id = $user['id'];
                    $sent->title = $subject;
                    $sent->email = $user['email'];
                    $sent->date_sent = date('Y/m/d');
                    $sent->save();
                }
            }
        }
        echo Console::ansiFormat("Email's sent !") . "\n";
    }
}
