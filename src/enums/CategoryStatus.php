<?php

namespace app\enums;

enum CategoryStatus: string
{
    case ACTIVE = 'active';
    case PENDING = 'pending';
    case DELETED = 'deleted';

    use \app\components\BaseEnum;
}
