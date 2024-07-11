<?php

namespace app\enums;

enum CategoryStatus: string
{
    case ACTIVE = 'activated';
    case PENDING = 'pending';
    case DELETED = 'deleted';

    use \app\components\BaseEnum;
}
