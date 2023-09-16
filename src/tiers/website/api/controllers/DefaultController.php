<?php

namespace app\tiers\website\api\controllers;

use yii\rest\Controller;

class DefaultController extends Controller
{
    public function actionLogin()
    {
        return preLogin('client');
    }
    
}
