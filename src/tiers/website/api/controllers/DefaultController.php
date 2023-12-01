<?php

namespace app\tiers\website\api\controllers;

use app\enums\UserStatus;
use app\models\Client;
use app\models\User;
use yii\rest\Controller;

class DefaultController extends Controller
{
    public function actionLogin()
    {
        return preLogin('client');
    }

    public function actionSignup()
    {
        $data = post('data');
        $name = $data['name'];
        $email = $data['username'];
        $password = $data['password'];
        $phone = $data['phone'];
        $type = 'client';

        if ($name && $email && $password && $type) {
            $user = new User();
            $user->username = $email;
            $user->setPassword($password);
            $user->type = $type;
            $user->status = UserStatus::ACTIVE->value;
            if ($user->save()) {
                $client = new Client();
                $client->id = $user->id;
                $client->name = $name;
                $client->email = $email;
                $client->phone = $phone;
                if ($client->save()) {
                } else {
                    print_r($client->errors);
                }
            } else {
                print_r($user->errors);
            }
        }

        return 0;
    }

    public function actionChangePassword()
    {
        $data = post('data');
        $user = User::findOne($data['client']);
        $oldPass = $user->password_hash;
        $user->setPassword($data['oldPassword']);

        if ($oldPass == $user->password_hash) {
            $user->setPassword($data['password']);
            $user->save();
        } else {
            error('Incorrect old password');
        }
    }
}
