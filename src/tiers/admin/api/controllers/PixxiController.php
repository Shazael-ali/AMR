<?php

namespace app\tiers\admin\api\controllers;

use app\components\inherits\rest\SController;

class PixxiController extends SController
{
    public function actionSyncPixxicrm()
    {
        Pixxi::syncPixxicrm();
    }
}
