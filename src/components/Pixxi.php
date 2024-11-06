<?php

namespace app\components;

use app\enums\CategoryStatus;
use app\enums\ContentStatus;
use app\models\Category;
use app\models\CategoryLocal;
use app\models\Content;
use app\models\ContentCategory;
use app\models\ContentLocal;
use app\models\Pixxicrm;
use app\models\TypeList;
use DateTime;
use yii\helpers\Console;
use yii\helpers\Json;
use yii\base\Component;
use yii\httpclient\Client;

class Pixxi extends Component
{

    static $offplan_values = ['OFF_PLAN_PRIMARY', 'OFF_PLAN', 'OFF_PLAN_SECONDARY'];
    static $residential_values = [
        'APARTMENT', 'VILLA',
        'TOWNHOUSE', 'PENTHOUSE',
        'HOTEL_APARTMENT', 'DUPLEX',
        'RESIDENTIAL_FLOOR',
        'RESIDENTIAL_PLOT',
        'RESIDENTIAL_BUILDING',
        'COMPOUND'
    ];
    static  $commertial_values = [
        'OFFICE', 'SHOP',
        'COMMERCIAL_BUILDING',
        'COMMERCIAL_FLOOR',
        'COMMERCIAL_PLOT',
        'LABOR_CAMP', 'RETAIL',
        'SHOW_ROOM',
        'COMMERCIAL_VILLA',
        'WAREHOUSE', 'FARM', 'FACTORY',
        'HOTEL'
    ];

    // public static function truePixxi($list){
    //     foreach ($list as $property) {
    //         $id = $property['id'];
    //         $pixxi = Pixxicrm::find()->where(['remote_id' => $id])->one();
    //         $pixxi->remote_id=$property['propertyId'];
    //         $pixxi->save();
    //     }
    // }

    public static function typelist($type)
    {
        $res = TypeList::find()->select('label')->where(['type' => $type])->all();
        $types = array_map(function ($res) {
            return $res->label;
        }, $res);

        return $types;
    }

    public static function syncPixxicrm()
    {
        $headers = [
            'content-type' => 'application/json',
            "X-PIXXI-TOKEN" => "jp68X9QuZBi5y-VFa1zU9PRs4ifajQwH"
        ];

        // Fetch Data
        $response = Api::post(
            'https://dataapi.pixxicrm.ae/pixxiapi/v1/properties/AMR/',
            $headers,

            [
                "dateStart" => "2000-01-01 00:00:00",
                "dateEnd" => "2030-01-01 23:59:59",
                "status" => "ACTIVE",
                "size" => 10000
            ]
        );
        // $headers = [
        //     'X-PIXXI-TOKEN: jp68X9QuZBi5y-VFa1zU9PRs4ifajQwH'
        // ];
        // $response = Api::post('https://dataapi.pixxicrm.ae/pixxiapi/v1/properties/AMR/', ['X-PIXXI-TOKEN: jp68X9QuZBi5y-VFa1zU9PRs4ifajQwH'], [
        //     "dateStart" => "2000-01-01 00:00:00",
        //     "dateEnd" => "2030-01-01 23:59:59",
        //     "status" => "ACTIVE",
        //     "size" => 10000
        // ]);



        echo Console::ansiFormat("Request Results:", [Console::FG_YELLOW]) . "\n";

        if ($response->data['statusCode'] == 200) {
            echo Console::ansiFormat("Message:" . $response->data['message'], [Console::FG_GREEN]) . "\n";
            $data = $response->data['data'];
            $list = $data['list'];
            $totalListings = $data['totalListings'];
            $listOfIds = [];

            //Parents Categories ( get or create )
            $countryCat = Pixxi::initCategory('Country');
            $listingTypeCat = Pixxi::initCategory('Listing Type');
            $propertyTypeCat = Pixxi::initCategory('Property Type');
            $offplanCategory = Pixxi::initCategory('OFF-PLAN');

            //Children Categories ( get or create )
            $uaeCategory = Pixxi::initCategory('UAE', $countryCat);
            $sellCategory = Pixxi::initCategory('SELL', $listingTypeCat);
            $rentCategory = Pixxi::initCategory('RENT', $listingTypeCat);
            $commercialCategory = Pixxi::initCategory('COMMERCIAL', $propertyTypeCat);
            $residentialCategory = Pixxi::initCategory('RESIDENTIAL', $propertyTypeCat);

            echo Console::ansiFormat("Found a list of " . $totalListings . ' Listings', [Console::FG_PURPLE]) . "\n";

            foreach ($list as $property) {
                $id = $property['propertyId'];
                //$id = $property['id'];
                $title = $property['title'];
                $description = $property['description'];
                $community = $property['community'];
                $region = $property['region'];
                $developer = $property['developer'];
                $developerLogo = $property['developerLogo'];
                $listingType = $property['listingType'];
                $price = $property['price'];
                $size = $property['size'];
                $plotsize = $property['plotSize'];
                $photos = $property['photos']; //array
                $amenities = $property['amenities']; //array
                $bedRooms = $property['bedRooms'];
                $propertyType = $property['propertyType']; //array exemple RESIDENTIAL
                $agent = $property['agent']; // id-phone-email-avatar-name
                $options = $property[strtolower($listingType) . 'Param'];


                $pixxi = Pixxicrm::find()->where(['remote_id' => $id])->one();
                //NEW RECORD
                if (!$pixxi) {
                    // Remote Instance Creation
                    $pixxi = new Pixxicrm();
                    $pixxi->remote_id = $id;
                    // Local Property content creation
                    $content = new Content();
                    $content->type = 'listings';
                    $content->status = ContentStatus::ACTIVE->value;
                    $content->position = 0;
                    //initialize ATTRS fields
                    $attrs = [
                        'listingType' => $listingType,
                        'community' => $community,
                        'region' => $region,
                        'price'  => $price,
                        'size' => $size,
                        'plotsize' => $plotsize,
                        'bedRooms' => $bedRooms,
                        'propertyType' => implode(',', $propertyType),
                        'agentName' => $agent['name'],
                        'agentEmail' => $agent['email'],
                        'agentPhone' => $agent['phone'],
                        'agentAvatar' => [
                            'url' => $agent['avatar']
                        ],
                        'developer' => $developer,
                        'developerLogo' => $developerLogo
                    ];

                    if ($photos) {
                        $attrs['photos'] = implode(',', $photos);
                    } else {
                        $attrs['photos'] = null;
                    }
                    if ($amenities) {
                        $attrs['amenities'] = implode(',', $amenities);
                    } else {
                        $attrs['amenities'] = null;
                    }

                    if ($listingType == 'SELL') {
                        $attrs['completionStatus'] = $options['completionStatus'];
                        $attrs['rentExpiry'] = $options['rentExpiry'];
                        $attrs['acCharge'] = $options['acCharge'];
                        $attrs['serviceCharge'] = $options['serviceCharge'];
                        $attrs['occupancy'] = $options['occupancy'];
                        $attrs['buildYear'] = $options['buildYear'];
                        $attrs['bathrooms'] = $options['bathrooms'];

                        // $attrs['hasMortgage'] = $options['hasMortgage'];
                    } elseif ($listingType == 'RENT') {
                        $attrs['cheques'] = $options['cheques'];
                        $attrs['priceType'] = $options['priceType'];
                        $attrs['deposit'] = $options['deposit'];
                        $attrs['occupancy'] = $options['occupancy'];
                        $attrs['buildYear'] = $options['buildYear'];
                        $attrs['bathrooms'] = $options['bathrooms'];
                    } elseif ($listingType == 'NEW') {
                        $dateTime = new DateTime($options['handoverTime']);
                        $attrs['handoverTime']  = $dateTime->format("M, Y");
                        $attrs['totalUnits'] = $options['totalUnits'];
                        $attrs['maxSize'] = $options['maxSize'];
                        $attrs['minSize'] = $options['minSize'];
                        $attrs['bedroomMax'] = $options['bedroomMax'];
                        $attrs['bedroomMin'] = $options['bedroomMin'];
                        $attrs['serviceCharge'] = $options['serviceCharge'];
                        $floorPlans = [];
                        foreach ($options['floorPlan'] as $floorPlan) {
                            $floorPlans[] = [
                                'name' => $floorPlan['name'],
                                'planImages' => implode(',', $floorPlan['imgUrl'])
                            ];
                        }
                        $attrs['floorPlans'] = $floorPlans;
                        $paymentPlan = Json::decode($options['paymentPlan']);
                        $paymentPlans = [];
                        foreach ($paymentPlan as $key => $value) {
                            switch ($key) {
                                case 'one':
                                    $payment = 'First Installment ' . $value;
                                    break;
                                case 'two':
                                    $payment = 'Under Construction ' . $value;
                                    break;
                                case 'three':
                                    $payment = 'On Handover ' . $value;
                                    break;
                                case 'four':
                                    $payment = 'Post Handover ' . $value;
                                    break;
                                default:
                                    $payment = false;
                            }
                            if ($payment) {
                                $paymentPlans[] = [
                                    'payment' => $payment . '%'
                                ];
                            }
                            $attrs['paymentPlans'] = $paymentPlans;
                        }
                    }

                    $attrs['totalFloor'] = $options['totalFloor'];
                    $attrs['parking'] = $options['parking'];
                    if (isset($options['position'])) {
                        $attrs['location'] = $options['position'];
                        $attrs['lat'] = explode(",", $options['position'])[0];
                        $attrs['lng'] = explode(",", $options['position'])[1];
                    }

                    // $attrs['view360'] = $options['view360'];
                    // $attrs['video'] = [
                    //     'url' => $options['videoLink']
                    // ];
                    $content->attrs = Json::encode($attrs);

                    if ($content->save()) {
                        $pixxi->content_id = $content->id;
                        if ($pixxi->save()) {
                            //Contents locals creation
                            foreach (languages() as $lang) {
                                $local = new ContentLocal();
                                $local->content_id = $content->id;
                                $local->title = $title;
                                $local->excerpt = $description;
                                $local->language = $lang['value'];
                                if ($local->save()) {

                                    $listOfIds[] = $id;
                                } else {
                                    print_r($local->errors);
                                }
                            }
                            Pixxi::linkToCategories($uaeCategory, $content->id, $listingType, $sellCategory, $offplanCategory, $rentCategory, $propertyType[0], $residentialCategory, $commercialCategory);
                            echo Console::ansiFormat("Listing:" . $pixxi->remote_id . ' has been Created Successfully', [Console::FG_GREEN]) . "\n";
                        } else {
                            print_r($pixxi->errors);
                        }
                    } else {
                        print_r($content->errors);
                    }
                } else {
                    // ALREADY EXIST RECORD
                    $content = Content::findOne($pixxi->content_id);
                    $content->status = ContentStatus::ACTIVE->value;
                    $attrs =  $content->attrs;
                    //Edit ATTRS fields
                    $attrs['listingType'] = $listingType;
                    $attrs['community'] = $community;
                    $attrs['region'] = $region;
                    $attrs['price'] = $price;
                    $attrs['size'] = $size;
                    $attrs['plotsize'] = $plotsize;
                    $attrs['bedRooms'] = $bedRooms;
                    $attrs['propertyType'] = implode(',', $propertyType);
                    $attrs['agentName'] = $agent['name'];
                    $attrs['agentEmail'] = $agent['email'];
                    $attrs['agentPhone'] = $agent['phone'];
                    $attrs['agentAvatar'] = [
                        'url' => $agent['avatar']
                    ];
                    if ($photos) {
                        $attrs['photos'] = implode(',', $photos);
                    } else {
                        $attrs['photos'] = null;
                    }
                    if ($amenities) {
                        $attrs['amenities'] = implode(',', $amenities);
                    } else {
                        $attrs['amenities'] = null;
                    }
                    $attrs['developer'] = $developer;
                    $attrs['developerLogo'] = $developerLogo;

                    // Add specific options foreach of sell and rent listings
                    if ($listingType == 'SELL') {
                        $attrs['completionStatus'] = $options['completionStatus'];
                        $attrs['rentExpiry'] = $options['rentExpiry'];
                        $attrs['acCharge'] = $options['acCharge'];
                        $attrs['serviceCharge'] = $options['serviceCharge'];
                        // $attrs['hasMortgage'] = $options['hasMortgage'];
                        $attrs['bathrooms'] = $options['bathrooms'];
                        $attrs['occupancy'] = $options['occupancy'];
                        $attrs['buildYear'] = $options['buildYear'];
                    } elseif ($listingType == 'RENT') {
                        $attrs['cheques'] = $options['cheques'];
                        $attrs['priceType'] = $options['priceType'];
                        $attrs['deposit'] = $options['deposit'];
                        $attrs['bathrooms'] = $options['bathrooms'];
                        $attrs['occupancy'] = $options['occupancy'];
                        $attrs['buildYear'] = $options['buildYear'];
                    } elseif ($listingType == 'NEW') {
                        $dateTime = new DateTime($options['handoverTime']);
                        $attrs['handoverTime']  = $dateTime->format("M, Y");
                        $attrs['totalUnits'] = $options['totalUnits'];
                        $attrs['maxSize'] = $options['maxSize'];
                        $attrs['minSize'] = $options['minSize'];
                        $attrs['bedroomMax'] = $options['bedroomMax'];
                        $attrs['bedroomMin'] = $options['bedroomMin'];
                        $attrs['serviceCharge'] = $options['serviceCharge'];
                        $floorPlans = [];
                        foreach ($options['floorPlan'] as $floorPlan) {
                            $floorPlans[] = [
                                'name' => $floorPlan['name'],
                                'planImages' => implode(',', $floorPlan['imgUrl'])
                            ];
                        }
                        $attrs['floorPlans'] = $floorPlans;
                        $paymentPlan = Json::decode($options['paymentPlan']);
                        $paymentPlans = [];
                        foreach ($paymentPlan as $key => $value) {
                            switch ($key) {
                                case 'one':
                                    $payment = 'First Installment ' . $value;
                                    break;
                                case 'two':
                                    $payment = 'Under Construction ' . $value;
                                    break;
                                case 'three':
                                    $payment = 'On Handover ' . $value;
                                    break;
                                case 'four':
                                    $payment = 'Post Handover ' . $value;
                                    break;
                                default:
                                    $payment = false;
                            }
                            if ($payment) {
                                $paymentPlans[] = [
                                    'payment' => $payment . '%'
                                ];
                            }
                            $attrs['paymentPlans'] = $paymentPlans;
                        }
                    }
                    //add mutual options
                    $attrs['totalFloor'] = $options['totalFloor'];
                    $attrs['parking'] = $options['parking'];
                    if (isset($options['position'])) {
                        $attrs['location'] = $options['position'];
                        $attrs['lat'] = explode(",", $options['position'])[0];
                        $attrs['lng'] = explode(",", $options['position'])[1];
                    }
                    // $attrs['view360'] = $options['view360'];
                    // $attrs['video'] = [
                    //     'url' => $options['videoLink']
                    // ];
                    $content->attrs = Json::encode($attrs);

                    if ($content->save()) {
                        if ($pixxi->save()) {
                            //Contents locals creation
                            $locals = $content->locals;
                            foreach ($locals as $local) {
                                $local->title = $title;
                                $local->excerpt = $description;
                                if ($local->save()) {
                                    $listOfIds[] = $id;
                                } else {
                                    print_r($local->errors);
                                }
                            }

                            Pixxi::linkToCategories($uaeCategory, $content->id, $listingType, $sellCategory, $offplanCategory, $rentCategory, $propertyType[0], $residentialCategory, $commercialCategory);
                            echo Console::ansiFormat("Listing:" . $pixxi->remote_id . ' has been Updated Successfully', [Console::FG_CYAN]) . "\n";
                        } else {
                            print_r($pixxi->errors);
                        }
                    } else {
                        print_r($content->errors);
                    }
                }
            }

            // Delete unactive contents
            if (count($listOfIds) > 0) {
                $unActiveListings = Pixxicrm::find()->joinWith('content')->where(['not in', 'remote_id', $listOfIds])->andWhere(['content.status' => 'active'])->all();
                foreach ($unActiveListings as $pixxiItem) {
                    $pixxiContent = $pixxiItem->content;
                    $pixxiContent->status = ContentStatus::DELETED->value;
                    if ($pixxiContent->save()) {
                        echo Console::ansiFormat("Listing:" . $pixxiItem->remote_id . ' has been deleted', [Console::FG_YELLOW]) . "\n";
                    } else {
                        print_r($pixxiContent->errors);
                    }
                }
                echo Console::ansiFormat(count($unActiveListings) . " of listing: has been deleted", [Console::FG_PURPLE]) . "\n";
            }
        } else {
            echo Console::ansiFormat("Request failed with message:" . $response->data['message'], [Console::FG_RED]) . "\n";
        }
    }


    public static function initCategory(string $title, $parent = null)
    {
        $category = Category::find()->joinWith(['local local'])->where(['local.title' => $title])->one();
        if (!$category) {

            $category = new Category();
            $category->type = 'listings';
            $category->parent_id = $parent;
            $category->path = '';
            $category->position = 0;
            $category->status = CategoryStatus::ACTIVE->value;

            if ($category->save()) {
                foreach (languages() as $lang) {
                    $local = new CategoryLocal();
                    $local->category_id = $category->id;
                    $local->title = $title;
                    $local->excerpt = '';
                    $local->language = $lang['value'];
                    if ($local->save()) {
                    } else {
                        print_r($local->errors);
                    }
                }
                return $category->id;
            }
        } else {
            return $category->id;
        }
    }
    public static function linkContent(int $content, int $category)
    {
        $contentCategory = new ContentCategory();
        $contentCategory->content_id = $content;
        $contentCategory->category_id = $category;
        if (!$contentCategory->save()) {
            print_r($contentCategory->errors);
            return false;
        } else {
            return true;
        }
    }

    public static function linkToCategories(int $uaeCategory, int $content, string $listingType, int $sellCategory, int $offplanCategory, string $rentCategory, string $propertyType, int $residentialCategory, int $commercialCategory, string $completionStatus = null)
    {
        //link to UAE country
        if ($uaeCategory) {
            Pixxi::linkContent($content, $uaeCategory);
        }
        // Link to SEll, RENT or OFFPLAN
        switch ($listingType) {
            case 'SELL':
                Pixxi::linkContent($content, $sellCategory);
                break;
            case 'RENT':
                Pixxi::linkContent($content, $rentCategory);
                break;
            default:
                Pixxi::linkContent($content, $offplanCategory);
        }


        // Link to commertial or residential categories
        // if (in_array($propertyType, Pixxi::$residential_values)) {
        //     Pixxi::linkContent($content, $residentialCategory);
        // } elseif (in_array($propertyType, Pixxi::$commertial_values)) {
        //     Pixxi::linkContent($content, $commercialCategory);
        // }

        if (in_array($propertyType, pixxi::typelist('residentials'))) {
            Pixxi::linkContent($content, $residentialCategory);
        } elseif (in_array($propertyType, pixxi::typelist('commercials'))) {
            Pixxi::linkContent($content, $commercialCategory);
        }
    }
}
