<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\EmailSent;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;

use app\models\Client;
use yii\data\ActiveDataProvider;
use yii\validators\DateValidator;

class EmailSentController extends ActiveController
{
    public $modelClass = EmailSent::class;

    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel([...$fields, 'title' => null, 'email' => null]))

                    ->addRule(['id'], 'safe')
                    ->addRule(['newsletter_id', 'subscriber_id', 'date_sent', 'title', 'email'], 'trim')
                    ->addRule(['newsletter_id', 'subscriber_id', 'date_sent', 'title', 'email'], 'string');
            },
        ];
        return $actions;
    }

    // public function actions()
    // {
    //     $actions = parent::actions();
    //     $actions['index']['dataFilter'] = [
    //         'class' => ActiveDataFilter::class,
    //         'searchModel' => function () {
    //             $fields = (new $this->modelClass())->attributes;
    //             return (new DynamicModel([...$fields, 'title' => null, 'email' => null]))
    //                 ->addRule(['id'], 'safe')
    //                 ->addRule(['subscriber_id', 'newsletter_id', 'title', 'email'], 'trim')
    //                 ->addRule(['title', 'email'], 'string')
    //                 ->addRule(['date'], createObject([
    //                     'class' => DateValidator::class,
    //                     'format' => 'php:Y-m-d',
    //                     'type' => DateValidator::TYPE_DATE
    //                 ]));
    //         },

    //         'attributeMap' => [
    //             'id' => '{{sentemail}}.[[id]]',
    //             'date' => '{{sentemail}}.[[day]]',
    //             'title' => '{{newsletter}}.[[title]]',
    //             'email' => '{{Subscriber}}.[[email]]',
    //         ],
    //     ];
    //     $actions['index']['prepareDataProvider'] = function ($action, $filter) {

    //         $requestParams = request()->getBodyParams();
    //         if (empty($requestParams)) {
    //             $requestParams = request()->getQueryParams();
    //         }

    //         $query = $this->modelClass::find()->alias('sentemail');
    //         $query->joinWith([
    //             'subscriber' => function ($query) {
    //                 $query->alias('Subscriber');
    //             }
    //         ], true, 'LEFT JOIN')
    //             ->joinWith([
    //                 'newsletter' => function ($query) {
    //                     $query->alias('newsletter');
    //                 }
    //             ], true, 'LEFT JOIN');

    //         if (!empty($filter)) {
    //             $query->andWhere($filter);
    //         }
    //         return createObject([
    //             'class' => ActiveDataProvider::class,
    //             'query' => $query,
    //             'pagination' => [
    //                 'params' => $requestParams,
    //             ],
    //             'sort' => [
    //                 'params' => $requestParams,
    //             ],
    //         ]);
    //     };

    //     return $actions;
    // }
}
