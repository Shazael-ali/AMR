<?php

namespace app\commands;

use app\components\Pixxi;
use yii\console\Controller;

class PixxicrmController extends Controller
{
    public function actionSyncPixxicrm()
    {
        Pixxi::syncPixxicrm();
    }
}
