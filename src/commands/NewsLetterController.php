<?php

namespace app\commands;

use app\models\Booking;
use app\models\EmailSent;
use app\models\Newsletter;
use app\models\Subscriber;
use yii\console\Controller;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\Console;

class NewsLetterController extends Controller
{
    public function actionSend()
    {
        $newsletter = Newsletter::find()->Where(['like', 'status', 'activated'])->one();

        $query = (new Query())
            ->select(['email_sent.subscriber_id as uid'])
            ->from('email_sent')
            ->innerJoin('newsletter', 'email_sent.newsletter_id = newsletter.id')
            ->where(['like', 'newsletter.status', 'activated']);
        $olduser = $query->all();
        $userIds = [];
        foreach ($olduser as $uid) {
            $userIds[] = $uid['uid'];
        }



        $count = 0;
        if ($newsletter) {
            $users = Subscriber::find()->where(['like', 'status', 'activated'])->andWhere(['not in', 'id', $userIds])->all();
            if ($users) {
                $count = Subscriber::find()->where(['like', 'status', 'activated'])->andWhere(['not in', 'id', $userIds])->count();
                foreach ($users as $user) {


                    $subject = $newsletter['subject'];
                    $message = mailer()->compose([
                        'html' => '@resources/mail/newsletter/email.php',
                    ], ['data' => $newsletter])

                        ->setTo([$user['email']])
                        ->setFrom([param('sch_senderEmail') => 'AMR Newsletter : ' . $newsletter['title']])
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
        echo Console::ansiFormat("Email's sent to " . $count . " subscribers !") . "\n";
    }
}
