<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\TypeList;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;
use yii\data\ActiveDataProvider;


class TypeListController extends ActiveController
{
    public $modelClass = TypeList::class;



    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel($fields))
                    ->addRule(['id'], 'safe')
                    ->addRule(['type', 'value', 'label', 'status'], 'trim')
                    ->addRule(['type', 'value', 'label', 'status'], 'string');
            },
            'attributeMap' => [
                'id' => '{{typelisting}}.[[id]]',
                'type' => '{{typelisting}}.[[type]]',
                'label' => '{{typelisting}}.[[label]]',
                'value' => '{{typelisting}}.[[value]]',

            ],
        ];
        $actions['index']['prepareDataProvider'] = function ($action, $filter) {

            $requestParams = request()->getBodyParams();
            if (empty($requestParams)) {
                $requestParams = request()->getQueryParams();
            }

            $query = $this->modelClass::find()->alias('typelisting');

            if (!empty($filter)) {
                $query->andWhere($filter);
            }
            // else {
            //     $query->andWhere('type like "residentials" ');
            // }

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
