<?php

namespace app\enums;

enum TypeList: string
{
    case residentials = 'residentials';
    case commercials = 'commercials';

    use \app\components\BaseEnum;
}
