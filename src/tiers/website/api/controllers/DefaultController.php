<?php

namespace app\tiers\website\api\controllers;

use app\enums\UserStatus;
use app\models\Client;
use app\models\User;
use Yii;
use yii\helpers\Url;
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
        $user->setPassword($data['password']);
        $user->save();
    }
    public function actionSendForgotEmail()
    {
        $data = post('data');
        $email = $data['username'];
        $user = User::find()->where(['like', 'username', $email])->one();
        if ($user) {



            $password_reset_token = Yii::$app->security->generateRandomString(16);


            $user->password_reset_token = "$password_reset_token";
            $user->save();


            $subject = "Forget Your Password";
            //$url = Yii::$app->homeUrl . "/emailforgotten?token=" . $password_reset_token;
            $url = createUrl('/changepassword', ['token' => $password_reset_token], "/");;
            $message = mailer()->compose([
                'html' => '@resources/mail/forgotpassword/html.php',
            ], ['data' => $data, 'password_reset_token' => $password_reset_token, 'url' => $url])

                ->setTo([$data['username']])
                ->setFrom([param('receiverEmail') => param('receiverName')])
                ->setSubject($subject);

            $message->send();

            return $user;
        } else {
            return 0;
        }
    }
    public function actionSetNewPassword()
    {
        $token = post('token');
        $data = post('data');
        $password = $data['password'];
        $user = User::find()->where(['like', 'password_reset_token', $token])->one();
        if ($user) {
            $user->password = $password;
            $user->password_reset_token = null;
            $user->save();
            return 1;
        } else {
            return 0;
        }
    }
}
