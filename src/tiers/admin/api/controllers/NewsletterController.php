<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\EmailSent;
use app\models\Newsletter;
use app\models\Subscriber;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;
use yii\data\ActiveDataProvider;
use yii\db\Query;

class NewsletterController extends ActiveController
{
    public $modelClass = Newsletter::class;
    public function beforeAction($action)
    {


        if (in_array($action->id, ['create', 'update'])) {
        }
        return parent::beforeAction($action);
    }





    public function actions()
    {

        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel($fields))
                    ->addRule(['id'], 'safe')
                    ->addRule(['title', 'subject', 'template', 'status'], 'trim')
                    ->addRule(['title', 'subject', 'template', 'status'], 'string');
            },
        ];
        return $actions;
    }

    public function actionSendNewsletter()
    {
        $model = post('data');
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
        $subscribers = Subscriber::find()->where(['like', 'status', 'activated'])->andWhere(['not in', 'id', $userIds])->all();
        $count = Subscriber::find()->where(['like', 'status', 'activated'])->andWhere(['not in', 'id', $userIds])->count();
        if ($subscribers) {
            foreach ($subscribers as $item) {
                $subject = $model['subject'];
                $message = mailer()->compose([
                    'html' => '@resources/mail/newsletter/email.php',
                ], ['data' => $model])

                    ->setTo([$item->email])
                    ->setFrom([param('sch_senderEmail') => 'AMR Newsletter : ' . $model['title']])
                    ->setSubject($subject);
                $message->send();

                $sent = new EmailSent;
                $sent->newsletter_id = $model['id'];
                $sent->subscriber_id = $item->id;
                $sent->title = $subject;
                $sent->email = $item->email;
                $sent->date_sent = date('Y/m/d');
                $sent->save();
            }
        }
        return $count;
        // $newslleter = Newsletter::findOne($model['id']);
        // $newslleter->status = "sent";
        // $newslleter->save();
    }

    public function actionUpdateNewsletter()
    {
        $model = post('data');

        if ($model['status'] == "activated") {
            $news = Newsletter::find()->where(['like', 'status', 'activated'])->all();
            if ($news) {
                foreach ($news as $item) {
                    $item->status = "pending";
                    $item->save();
                }
            }
        }

        $news = Newsletter::findone($model['id']);
        $news->title = $model['title'];
        $news->subject = $model['subject'];
        $news->message = $model['message'];
        $news->status = $model['status'];
        $news->schedule_date = $model['schedule_date'];
        $news->save();
    }

    public function actionAddNewsletter()
    {
        $model = post('data');

        if ($model['status'] == "activated") {
            $news = Newsletter::find()->where(['like', 'status', 'activated'])->all();
            if ($news) {
                foreach ($news as $item) {
                    $item->status = "pending";
                    $item->save();
                }
            }
        }

        $news = new Newsletter;
        $news->title = $model['title'];
        $news->subject = $model['subject'];
        $news->message = $model['message'];
        $news->status = $model['status'];
        $news->schedule_date = $model['schedule_date'];
        $news->save();
    }
}
