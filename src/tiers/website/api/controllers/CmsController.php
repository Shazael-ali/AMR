<?php

namespace app\tiers\website\api\controllers;

use app\components\inherits\rest\Controller;
use app\enums\ContentStatus;
use app\models\Booking;
use app\models\Category;
use app\models\Content;
use app\models\Client;
use app\models\ContentCategory;
use app\models\Setting;
use Exception;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use yii\helpers\Url;

class CmsController extends Controller
{
    public function actionContent($id)
    {
        if (is_string($id)) {
            $id = Setting::reference($id)?->value ?? $id;
        }

        return Content::find()->where(['content.id' => $id, 'content_local.language' => language()])->joinWith(['local'], false, 'INNER JOIN')->one()?->toArray([], ['local'], true) ?? null;
    }

    public function actionContents($type)
    {
        $query = Content::find()->where(['content.type' => $type, 'content_local.language' => language()])->joinWith(['local'], false, 'INNER JOIN')->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_ASC]);

        return \createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
        ]);
    }

    public function actionSearch($keyword, $type = null)
    {
        $query = Content::find()->where(['content_local.language' => language()])->andWhere(new Expression('content_local.plain_text like :keyword OR content_local.title like :keyword OR content_local.excerpt like :keyword', [':keyword' => "%$keyword%"]))->joinWith(['local'], false, 'INNER JOIN')->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_ASC]);
        if ($type) {
            $query = $query->andWhere(['content.type' => $type]);
        }

        return \createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
        ]);
    }

    //custom apis...

    public function actionListings($page = 1, $pageSize = 8)
    {
        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;
        $data = post('data');
        $keywords = post('keywords');
        $lat = post('lat');
        $lng = post('lng');
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value)->id ?? 0;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->where([
                'content.type' => 'listings',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);

        //exclude offplans
        if ($offplan) {
            $query->andWhere([
                'not in', 'content.id',
                ContentCategory::find()
                    ->select('content_id')
                    ->where(['category_id' => $offplan])
            ]);
        }

        if ($data['price']) {
            $query->andWhere(['<=', new Expression('CAST(JSON_EXTRACT(content.attrs, \'$.price\') AS DECIMAL(10,2))'), $data['price']]);
        }

        if ($data['baths']) {
            if ($data['baths'] == '6+') {
                $query->andWhere(['>=', new Expression('CAST(JSON_EXTRACT(content.attrs, \'$.bathrooms\') AS DECIMAL(10,2))'), 6]);
            } else {
                $query->andWhere(['JSON_EXTRACT(content.attrs, \'$.bathrooms\')' => $data['baths']]);
            }
        }

        if ($data['beds']) {
            if ($data['beds'] == '8+') {
                $query->andWhere(['>=', new Expression('CAST(JSON_EXTRACT(content.attrs, \'$.bedRooms\') AS DECIMAL(10,2))'), 8]);
            } else {
                $query->andWhere(['JSON_EXTRACT(content.attrs, \'$.bedRooms\')' => $data['beds']]);
            }
        }

        if ($data['area']) {
            $query->andWhere(['like', 'JSON_EXTRACT(content.attrs, \'$.region\')', $data['area']]);
        }

        if ($data['listingType']) {
            $query->innerJoin('content_category listingTypeCat', 'content.id = listingTypeCat.content_id');
            $query->andWhere(['listingTypeCat.category_id' => $data['listingType']]);
        }

        if ($data['propertyType'] && $data['propertyType'] != '') {
            if (preg_match('/^\d+$/', $data['propertyType'])) {
                $query->innerJoin('content_category propertyTypeCat', 'content.id = propertyTypeCat.content_id');
                $query->andWhere(['propertyTypeCat.category_id' => $data['propertyType']]);
            } else {
                $query->andWhere(['JSON_EXTRACT(content.attrs, \'$.propertyType\')' => $data['propertyType']]);
            }
        }

        if ($data['listingCountry']) {
            $query->innerJoin('content_category listingCountryCat', 'content.id = listingCountryCat.content_id');
            $query->andWhere(['listingCountryCat.category_id' => $data['listingCountry']]);
        }

        if (!empty($keywords)) {
            $query->andWhere(['like', 'content_local.title', $keywords]);
        }

        // if ($lat && $lng) {
        //     $distanceThreshold = 20; // Set your desired distance threshold here
        //     $query->andWhere(new \yii\db\Expression("
        //         (6371 * acos(cos(radians({$lat})) * cos(radians(JSON_EXTRACT(content.attrs, '$.lat'))) * cos(radians(JSON_EXTRACT(content.attrs, '$.lng')) - radians({$lng})) + sin(radians({$lat})) * sin(radians(JSON_EXTRACT(content.attrs, '$.lat'))))) <= {$distanceThreshold}
        //     "));
        // }

        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $listingsCount = $query->count();
        $query->offset($offset)->limit($limit);
        $listings =  $query->all();
        $isThereMore = ($listingsCount - ($pageSize * $page)) > 0  ? true : false;

        return [
            'listings' => $listings,
            'isThereMore' => $isThereMore,
        ];
    }

    public function actionLatestApartments($page = 1, $pageSize = 8)
    {
        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value)->id ?? 0;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->where([
                'content.type' => 'listings',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);
        if ($offplan) {
            $query->andWhere([
                'not in', 'content.id',
                ContentCategory::find()
                    ->select('content_id')
                    ->where(['category_id' => $offplan])
            ]);
        }
        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');

        $query->offset($offset)->limit($limit);
        return  $query->all();
    }

    public function actionListingsCompare()
    {
        $listingId = post("listing");
        $listing = Content::findOne($listingId);

        $compareListings = Content::find()->where([
            'status' => ContentStatus::ACTIVE->value, 'JSON_EXTRACT(content.attrs, \'$.listingType\')' => $listing->attrs['listingType'],
            'JSON_EXTRACT(content.attrs, \'$.propertyType\')' => $listing->attrs['propertyType']
        ])->andWhere(['<>', 'id', $listingId])->all();

        return $compareListings;
    }

    public function actionProjects($country, $category = null, $page = 1, $pageSize = 6)
    {

        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->innerJoin('content_category', 'content.id = content_category.content_id')
            ->where([
                'content.type' => 'global-projects',
                'content_local.language' => language(),
                'content_category.category_id' => $country,
                'content.status' => ContentStatus::ACTIVE->value
            ]);
        if ($category) {
            $query->innerJoin('content_category cat', 'content.id = cat.content_id');
            $query->andWhere(['cat.category_id' => $category]);
        }
        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $projectsCount = $query->count();
        $query->offset($offset)->limit($limit);
        $projects =  $query->all();
        $isThereMore = ($projectsCount - ($pageSize * $page)) > 0  ? true : false;

        return [
            'projects' => $projects,
            'isThereMore' => $isThereMore,
        ];
    }

    public function actionSimilarProperties($page = 1, $pageSize = 8)
    {
        $categories = post('categories');
        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value)->id ?? 0;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->where([
                'content.type' => 'listings',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);

        if ($offplan) {
            $query->andWhere([
                'not in', 'content.id',
                ContentCategory::find()
                    ->select('content_id')
                    ->where(['category_id' => $offplan])
            ]);
        }

        foreach ($categories as $category) {
            $alias = 'cat_' . $category['id'];
            $query->innerJoin('content_category ' . $alias, 'content.id = ' . $alias . '.content_id');
            $query->andWhere([$alias . '.category_id' => $category['id']]);
        }

        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');

        $query->offset($offset)->limit($limit);
        return  $query->all();
    }


    public function actionSimilarOffplans($page = 1, $pageSize = 8)
    {
        $developer = post('developer');
        $listing = post('listing');
        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value)->id ?? 0;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->where([
                'content.type' => 'listings',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value,
                'JSON_EXTRACT(content.attrs, \'$.developer\')' => $developer
            ])->andWhere(['<>', 'content.id', $listing]);

        if ($offplan) {
            $alias = 'cat_' . $offplan;
            $query->innerJoin('content_category ' . $alias, 'content.id = ' . $alias . '.content_id');
            $query->andWhere([$alias . '.category_id' => $offplan]);
        }

        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');

        $query->offset($offset)->limit($limit);
        return  $query->all();
    }

    public function actionServices($id)
    {

        return Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->innerJoin('content_category', 'content.id = content_category.content_id')
            ->where([
                'content.type' => 'services',
                'content_local.language' => language(),
                'content_category.category_id' => $id,
                'content.status' => ContentStatus::ACTIVE->value
            ])->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC])->all();
    }


    public function actionAvailableTimes()
    {
        $day = get('day');
        return Booking::find()->where(['day' => $day, 'status' => 'available'])->all();
    }

    public function actionScheduleView()
    {
        $client = post('client');
        $target = post('booking');
        $property = post('property');
        $type = post('type');


        $booking = Booking::findOne($target);
        if ($booking->status != 'available') {
            return false;
        } else {
            $booking->client_id = $client;
            $booking->property_id = $property;
            $booking->status = 'reserved';
            $booking->type = $type;

            $bookclients = Client::findone($client);
            $isemail = $bookclients['email'];
            $isname = $bookclients['name'];


            $propertyurl = createUrl(['default/content', 'id' => $property]);

            if (!$booking->save()) {
                error('Error while Booking');
            } else {

                $subject = "Property Listing Request Received";
                $message = mailer()->compose([
                    'html' => '@resources/mail/booking/html.php',
                ], ['data' => $booking, 'bookuser' => $bookclients, 'propertyurl' => $propertyurl])

                    ->setTo([$isemail => $isname])
                    ->setFrom([param('book_senderEmail') => param('book_senderFromName')])
                    ->setSubject($subject);

                $message->send();

                $subjects = "New Property Listing Request from" . $isname;
                $messages = mailer()->compose([
                    'html' => '@resources/mail/booking/admin.php',
                ], ['data' => $booking, 'bookuser' => $bookclients, 'propertyurl' => $propertyurl])

                    ->setTo([param('book_senderEmail') => param('book_senderFromName')])
                    ->setFrom([param('book_senderEmail') => $isname])
                    ->setSubject($subjects);

                $messages->send();
            }
            return true;
        }
    }

    public function actionBlogs($category = null, $offset = 0, $pageSize = 6)
    {
        $limit = $pageSize;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->innerJoin('content_category', 'content.id = content_category.content_id')
            ->where([
                'content.type' => 'blogs',
                'content_local.language' => language(),
                'content_category.category_id' => $category,
                'content.status' => ContentStatus::ACTIVE->value,
            ]);
        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $newsCount = $query->count();
        $query->offset($offset)->limit($limit);
        $blogs =  $query->all();
        $isThereMore = ($newsCount - ($offset + $pageSize)) > 0  ? true : false;

        return [
            'blogs' => $blogs,
            'isThereMore' => $isThereMore,
        ];
    }

    public function actionProjectsCategories()
    {
        $refrenceCategoreis = Setting::reference("cms.categories.global-projects.categories");
        $categoriesParent = Category::findOne($refrenceCategoreis->value);
        $projectCategories = $categoriesParent->children;
        $categories = array_values(ArrayHelper::map($projectCategories, 'id', function ($row) {
            return $row->toArray([], ['local']);
        }));

        return $categories;
    }


    public function actionServiceProjects($service, $category = null)
    {
        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->innerJoin('content_category', 'content.id = content_category.content_id')
            ->where([
                'content.type' => 'global-projects',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);
        if ($category) {
            $query->innerJoin('content_category cat', 'content.id = cat.content_id');
            $query->andWhere(['cat.category_id' => $category]);
        }
        $query->andWhere(['JSON_EXTRACT(content.attrs, \'$.service\')' => $service]);
        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $allProjects =  $query->all();

        return  $allProjects;
    }

    public function actionReports($category = null)
    {
        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->innerJoin('content_category', 'content.id = content_category.content_id')
            ->where([
                'content.type' => 'reports',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);
        $query->innerJoin('content_category cat', 'content.id = cat.content_id');
        $query->andWhere(['cat.category_id' => $category]);
        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $reports =  $query->all();

        return  $reports;
    }
}
