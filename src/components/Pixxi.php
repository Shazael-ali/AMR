<?php

namespace app\components;

use app\enums\ContentStatus;
use app\models\CategoryLocal;
use app\models\Content;
use app\models\ContentCategory;
use app\models\ContentLocal;
use app\models\Pixxicrm;
use yii\helpers\Console;
use yii\helpers\Json;
use yii\httpclient\Client;
use yii\base\Component;

class Pixxi extends Component
{
    public static function syncPixxicrm()
    {
        // Create Http client instance and prepare request
        $client = new Client();
        $response = $client->createRequest()
            ->setMethod('POST')
            ->setFormat(Client::FORMAT_JSON)
            ->setUrl('https://pixxicrm.ae/api/sync/pixxi/AMR')
            ->setData([
                "dateStart" => "2000-01-01 00:00:00",
                "dateEnd" => "2030-01-01 23:59:59",
                "status" => "ACTIVE"
            ])
            ->addHeaders(['content-type' => 'application/json'])
            ->send();

        echo Console::ansiFormat("Request Results:", [Console::FG_YELLOW]) . "\n";

        if ($response->data['statusCode'] == 200) {
            echo Console::ansiFormat("Message:" . $response->data['message'], [Console::FG_GREEN]) . "\n";
            $data = $response->data['data'];
            $list = $data['list'];
            $totalListings = $data['totalListings'];
            $listOfIds = [];
            $uaeCategory = CategoryLocal::find()->where(['title' => 'UAE'])->one();

            echo Console::ansiFormat("Found a list of " . $totalListings . ' Listings', [Console::FG_PURPLE]) . "\n";

            foreach ($list as $property) {
                if ($property['listingType'] != "NEW") {
                    $id = $property['id'];
                    $title = $property['title'];
                    $description = $property['description'];
                    $listingType = $property['listingType'];
                    $price = $property['price'];
                    $size = $property['size'];
                    $photos = $property['photos']; //array
                    $bedRooms = $property['bedRooms'];
                    $propertyType = $property['propertyType']; //array exemple RESIDENTIAL
                    $agent = $property['agent']; // id-phone-email-avatar-name
                    $options = $property[strtolower($listingType) . 'Param'];


                    $pixxi = Pixxicrm::find()->where(['remote_id' => $id])->one();
                    //NEW RECORD
                    if (!$pixxi) {
                        // Remote Instance Creation
                        $pixxi = new Pixxicrm();
                        $pixxi->remote_id = $property['id'];
                        // Local Property content creation
                        $content = new Content();
                        $content->type = 'listings';
                        $content->status = ContentStatus::ACTIVE->value;
                        $content->position = 0;
                        //initialize ATTRS fields
                        $attrs = [
                            'price'  => $price,
                            'size' => $size,
                            'bedRooms' => $bedRooms,
                            'propertyType' => implode(',', $propertyType),
                            'agentName' => $agent['name'],
                            'agentEmail' => $agent['email'],
                            'agentPhone' => $agent['phone'],
                            'agentAvatar' => [
                                'url' => $agent['avatar']
                            ],
                            'photos' => implode(',', $photos)
                        ];

                        if ($listingType == 'SELL') {
                            $attrs['completionStatus'] = $options['completionStatus'];
                            $attrs['rentExpiry'] = $options['rentExpiry'];
                            $attrs['acCharge'] = $options['acCharge'];
                            $attrs['serviceCharge'] = $options['serviceCharge'];
                            $attrs['hasMortgage'] = $options['hasMortgage'];
                        } elseif ($listingType == 'RENT') {
                            $attrs['cheques'] = $options['cheques'];
                            $attrs['priceType'] = $options['priceType'];
                            $attrs['deposit'] = $options['deposit'];
                        }
                        $attrs['occupancy'] = $options['occupancy'];
                        $attrs['buildYear'] = $options['buildYear'];
                        $attrs['totalFloor'] = $options['totalFloor'];
                        $attrs['parking'] = $options['parking'];
                        $attrs['bathrooms'] = $options['bathrooms'];
                        $attrs['location'] = $options['position'];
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
                                if ($uaeCategory) {
                                    $ContentCategory = new ContentCategory();
                                    $ContentCategory->content_id = $content->id;
                                    $ContentCategory->category_id = $uaeCategory->category_id;
                                    if (!$ContentCategory->save()) {
                                        print_r($ContentCategory->errors);
                                    }
                                }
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
                        $attrs = [
                            'price'  => $price,
                            'size' => $size,
                            'bedRooms' => $bedRooms,
                            'propertyType' => implode(',', $propertyType),
                            'agentName' => $agent['name'],
                            'agentEmail' => $agent['email'],
                            'agentPhone' => $agent['phone'],
                            'agentAvatar' => [
                                'url' => $agent['avatar']
                            ],
                            'photos' => implode(',', $photos)
                        ];
                        $attrs['price'] = $price;
                        $attrs['size'] = $size;
                        $attrs['bedRooms'] = $bedRooms;
                        $attrs['propertyType'] = implode(',', $propertyType);
                        $attrs['agentName'] = $agent['name'];
                        $attrs['agentEmail'] = $agent['email'];
                        $attrs['agentPhone'] = $agent['phone'];
                        $attrs['agentAvatar'] = [
                            'url' => $agent['avatar']
                        ];
                        $attrs['photos'] = implode(',', $photos);

                        if ($listingType == 'SELL') {
                            $attrs['completionStatus'] = $options['completionStatus'];
                            $attrs['rentExpiry'] = $options['rentExpiry'];
                            $attrs['acCharge'] = $options['acCharge'];
                            $attrs['serviceCharge'] = $options['serviceCharge'];
                            $attrs['hasMortgage'] = $options['hasMortgage'];
                        } elseif ($listingType == 'RENT') {
                            $attrs['cheques'] = $options['cheques'];
                            $attrs['priceType'] = $options['priceType'];
                            $attrs['deposit'] = $options['deposit'];
                        }
                        $attrs['occupancy'] = $options['occupancy'];
                        $attrs['buildYear'] = $options['buildYear'];
                        $attrs['totalFloor'] = $options['totalFloor'];
                        $attrs['parking'] = $options['parking'];
                        $attrs['bathrooms'] = $options['bathrooms'];
                        $attrs['location'] = $options['position'];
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
                            } else {
                                print_r($pixxi->errors);
                            }
                        } else {
                            print_r($content->errors);
                        }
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
}
