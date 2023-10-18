<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\SController;
use app\components\Pixxi;

class PixxiController extends SController
{
    public function actionSyncPixxicrm()
    {
        Pixxi::syncPixxicrm();
    }
}
