<?php

namespace app\tiers\website\api\controllers;

use app\components\Api;
use app\components\inherits\rest\Controller;
use app\models\Category;
use app\models\Content;
use app\models\Setting;
use app\enums\ContentStatus;
use app\models\TypeList;
use Dotenv\Parser\Value;
use Exception;
use yii\caching\Dependency;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\helpers\Console;

class OffPlanController extends Controller
{

    public function actionGetDeveloper($size = 10000)
    {
        $header = [
            'Content-type' => 'application/json',
            "X-PIXXI-TOKEN" => param('amr_access_token')
        ];

        $url = 'https://dataapi.pixxicrm.ae/pixxiapi/v1/developer/list';
        $payload = ['size' => $size];


        $response = Api::post('https://dataapi.pixxicrm.ae/pixxiapi/v1/developer/list', $header, ['size' => $size]);
        try {
            $response = Api::post($url, $header, $payload);
            if (isset($response->data['data']['list'])) {
                return $response->data['data']['list'];
            } else {
                throw new Exception('Invalid response ');
            }
        } catch (Exception $e) {
            error_log('API request failed:' / $e->getMessage());
            return [];
        }
        return $response->data['data']['list'];
    }

    public function actionFilter()
    {
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value);
        $developer = \get('developer');
        $handover = \get('handover');
        $paymentPlan = \get('posthandover');
        $bedroomFilter = \get('room');
        $area = \get('area');
        $popertyType = \get('propertyType');
        $minPrice = \get('minPrice');
        $maxPrice = \get('maxPrice');


        $dependency = new \yii\caching\DbDependency([
            'sql' => 'SELECT MAX(content.updated_at) FROM `content` INNER JOIN `content_category` ON content_category.content_id = content.id
                WHERE `content.type` = "listings" AND `content_category.category_id` = :offplan',
            'params' => [':offplan' => $offplan->id],
        ]);

        $offPlans = Content::find()->alias('c')
            ->joinWith(['contentCategories contentCategories'])
            ->where(['contentCategories.category_id' => $offplan->id, 'status' => ContentStatus::ACTIVE->value])->groupBy(['c.id']);

        if ($developer) {
            $offPlans->andWhere(new Expression('json_EXTRACT(json_unquote(c.attrs), \'$.developer\') like :developer', [':developer' => "%$developer%"]));
        }
        if ($handover) {
            $offPlans->andWhere(new Expression('json_EXTRACT(json_unquote(c.attrs),\'$.handoverTime\') like :handoverTime', [':handoverTime' => "%$handover%"]));
        }
        if ($paymentPlan === 'PostHandHover') {
             $offPlans->andWhere(new Expression('CAST(json_EXTRACT(json_unquote(c.attrs),\'$.PostHandOver\') AS DECIMAL) > 0'));
           // $offPlans->andWhere(new Expression('json_Extract(json_unquote(attrs),\'$.PostHandOver\') as decimal > 0 '));
        }
        if ($area) {
            $offPlans->andWhere(new Expression('json_EXTRACT(json_unquote(c.attrs),\'$.region\') like :area', [':area' => "%$area%"]));
        }
        if ($bedroomFilter) {
            $offPlans->andWhere(new Expression('json_EXTRACT(json_unquote(c.attrs),\'$.floorPlans[*].rooms\') like :bedroomFilter', [':bedroomFilter' => "%$bedroomFilter%"]));
        }
        if ($popertyType) {
            $offPlans->andWhere(new Expression('json_EXTRACT(json_unquote(c.attrs),\'$.propertyType\') like :propertyType', [':propertyType' => "%$popertyType%"]));
        }
        if ($minPrice && $maxPrice) {

            $offPlans->andWhere(new Expression('CAST(json_EXTRACT(json_unquote(c.attrs),\'$.price\') AS DECIMAL) BETWEEN :minPrice AND :maxPrice', [
                ':minPrice' => $minPrice,
                ':maxPrice' => $maxPrice,
            ]));
        } elseif ($minPrice) {

            $offPlans->andWhere(new Expression('CAST(json_EXTRACT(json_unquote(c.attrs),\'$.price\') AS DECIMAL) >= :minPrice', [
                ':minPrice' => $minPrice,
            ]));
        } elseif ($maxPrice) {

            $offPlans->andWhere(new Expression('CAST(json_EXTRACT(json_unquote(c.attrs),\'$.price\') AS DECIMAL) <= :maxPrice', [
                ':maxPrice' => $maxPrice,
            ]));
        }

         // $offPlans->cache(true, $dependency);
        //  $count = $offPlans->count();

        return \createObject([
            'class' => ActiveDataProvider::class,
            'query' => $offPlans,
        ]);
    }


    public function actionGetResidentials()
    {
        return  TypeList::find()->where(['type' => 'residentials', 'status' => 'accepted'])->all();
    }

    public function actionGetCommertials()
    {
        return  TypeList::find()->where(['type' => 'commercials', 'status' => 'accepted'])->all();
    }
}
