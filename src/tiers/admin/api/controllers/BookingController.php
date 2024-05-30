<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\Booking;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;

use app\models\Client;
use yii\data\ActiveDataProvider;
use yii\validators\DateValidator;

class BookingController extends ActiveController
{
    public $modelClass = Booking::class;

    public function beforeAction($action)
    {

        if (in_array($action->id, ['create', 'update'])) {
            $this->modelClass::listen([
                $this->modelClass::EVENT_AFTER_UPDATE => function ($event) {
                    $this->afterSave($event->sender);
                },
            ]);
        }
        return parent::beforeAction($action);
    }

    protected function afterSave($data)
    {

        if ($data->status == 'reserved' || $data->status == 'deleted') {
            $bookclients = Client::findone($data->client_id);
            $isemail = $bookclients['email'];
            $isname = $bookclients['name'];
            $propertyurl = createUrl(['default/content', 'id' => $data->property_id]);

            if ($data->status == 'reserved') {
                $subject = "Update to Your Booking - New Date and Time";
            }

            if ($data->status == 'deleted') {
                $subject = "Cancellation of Your Booking";
            }


            $message = mailer()->compose([
                'html' => '@resources/mail/booking/status.php',
            ], ['data' => $data, 'isname' => $isname, 'propertyurl' => $propertyurl])

                ->setTo([$isemail => $isname])
                ->setFrom([param('book_senderEmail') => param('book_senderFromName')])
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
                return (new DynamicModel([...$fields, 'name' => null, 'email' => null]))
                    ->addRule(['id', 'from', 'to'], 'safe')
                    ->addRule(['type', 'status', 'name', 'email'], 'trim')
                    ->addRule(['type', 'status', 'name', 'email'], 'string')
                    ->addRule(['day'], createObject([
                        'class' => DateValidator::class,
                        'format' => 'php:Y-m-d',
                        'type' => DateValidator::TYPE_DATE
                    ]));
            },

            'attributeMap' => [
                'id' => '{{booking}}.[[id]]',
                'day' => '{{booking}}.[[day]]',
                'from' => '{{booking}}.[[from]]',
                'to' => '{{booking}}.[[to]]',
                'name' => '{{client}}.[[name]]',
                'email' => '{{client}}.[[email]]',
            ],
        ];
        $actions['index']['prepareDataProvider'] = function ($action, $filter) {

            $requestParams = request()->getBodyParams();
            if (empty($requestParams)) {
                $requestParams = request()->getQueryParams();
            }

            $query = $this->modelClass::find()->alias('booking');
            $query->joinWith([
                'client' => function ($query) {
                    $query->alias('client');
                }
            ], true, 'LEFT JOIN');

            if (!empty($filter)) {
                $query->andWhere($filter);
            } else {
                $query->andWhere('status like "reserved" ');
            }

            return createObject([
                'class' => ActiveDataProvider::class,
                'query' => $query,
                'pagination' => [
                    'params' => $requestParams,
                ],
                'sort' => [
                    'params' => $requestParams,
                ],
            ]);
        };

        return $actions;
    }
}
