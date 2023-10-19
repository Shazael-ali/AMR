<?php

namespace app\components;

use yii\httpclient\Client;
use yii\base\Component;

class Api extends Component
{
    public static function post(string $url, array $data = [])
    {
        $client = new Client();
        return $client->createRequest()
            ->setMethod('POST')
            ->setFormat(Client::FORMAT_JSON)
            ->setUrl($url)
            ->setData($data)
            ->addHeaders(['content-type' => 'application/json'])
            ->send();
    }
}
