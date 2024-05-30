<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\Request;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;

class RequestController extends ActiveController
{
    public $modelClass = Request::class;

    public function beforeAction($action)
    {

        if (in_array($action->id, ['create', 'update'])) {
            $this->modelClass::listen([
                $this->modelClass::EVENT_AFTER_INSERT => function ($event) {
                    $this->afterSave($event->sender);
                },
                $this->modelClass::EVENT_AFTER_UPDATE => function ($event) {
                    $this->afterSave($event->sender);
                },
            ]);
        }
        return parent::beforeAction($action);
    }

    protected function afterSave($model)
    {

        if ($model->status == 'accepted' || $model->status == 'rejected') {

            $subject = "Update on Your AMR Assessment Request";
            $message = mailer()->compose([
                'html' => '@resources/mail/schedule_property/status.php',
            ], ['data' => $model])

                ->setTo([$model->email => $model->first_name . " " . $model->last_name])
                ->setFrom([param('sch_senderEmail') => param('sch_senderFromName')])
                ->setSubject($subject);

            $message->send();
        }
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
                    ->addRule(['email', 'first_name', 'last_name', 'property_address', 'phone'], 'trim')
                    ->addRule(['email', 'first_name', 'last_name', 'type', 'status', 'property_address', 'phone'], 'string');
            },
        ];
        return $actions;
    }
}
