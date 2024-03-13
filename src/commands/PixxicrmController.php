<?php

namespace app\commands;

use app\components\Pixxi;
use yii\console\Controller;

class PixxicrmController extends Controller
{
    //once per day
    public function actionSyncPixxicrm()
    {
        Pixxi::syncPixxicrm();
    }
}
