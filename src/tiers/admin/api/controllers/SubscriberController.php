<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\Subscriber;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;

class SubscriberController extends ActiveController
{
    public $modelClass = Subscriber::class;

    // public function beforeAction($action)
    // {

    //     if (in_array($action->id, ['create', 'update'])) {
    //         $this->modelClass::listen([
    //             $this->modelClass::EVENT_AFTER_INSERT => function ($event) {
    //                 $this->afterSave($event->sender);
    //             },
    //             $this->modelClass::EVENT_AFTER_UPDATE => function ($event) {
    //                 $this->afterSave($event->sender);
    //             },
    //         ]);
    //     }
    //     return parent::beforeAction($action);
    // }

    // protected function afterSave($model)
    // {

    //     if ($model->status == 'accepted' || $model->status == 'rejected') {


    //         $subject = "Update on Your AMR Property Listing Request";
    //         $message = mailer()->compose([
    //             'html' => '@resources/mail/list_with_us/status.php',
    //         ], ['data' => $model])

    //             ->setTo([$model->email => $model->first_name . " " . $model->last_name])
    //             ->setFrom([param('lwu_senderEmail') => param('lwu_senderFromName')])
    //             ->setSubject($subject);

    //         $message->send();
    //     }
    // }


    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel($fields))
                    ->addRule(['id'], 'safe')
                    ->addRule(['email', 'first_name', 'last_name', 'phone', 'property_address', 'property_type'], 'trim')
                    ->addRule(['email', 'first_name', 'last_name', 'type', 'status', 'phone', 'property_address', 'property_type'], 'string');
            },
        ];
        return $actions;
    }
}
