<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\ListingRequest;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;

class ListingRequestController extends ActiveController
{
    public $modelClass = ListingRequest::class;

    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel($fields))
                    ->addRule(['id'], 'safe')
                    ->addRule(['email', 'first_name', 'last_name'], 'trim')
                    ->addRule(['email', 'first_name', 'last_name', 'type', 'status'], 'string');
            },
        ];
        return $actions;
    }
}
