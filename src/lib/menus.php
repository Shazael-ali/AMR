<?php

use yii\helpers\Url;

function navMenu()
{
    $menu = [
        [
            'label' => 'Buy',
            'url' => Url::to(['/default/buy'], true),
            'sub' => []
        ],
        [
            'label' => 'Rent',
            'url' => Url::to(['/default/rent'], true),
            'sub' => []
        ],
        [
            'label' => 'Offplan',
            'url' => Url::to(['/default/offplan'], true),
            'sub' => []
        ],
        [
            'label' => 'Mortgage Calculator',
            'url' => Url::to(['/default/calculator'], true),
            'sub' => []
        ],
        [
            'label' => 'Services',
            'url' => Url::to(['/default/services'], true),
            'sub' => []
        ],
        [
            'label' => 'Offplan',
            'url' => Url::to(['/default/offplan'], true),
            'sub' => []
        ],
    ];
    return $menu;
}

function footerMenu1()
{
    $menu = [];
    return $menu;
}

function footerMenu2()
{
    $menu = [];
    return $menu;
}
function footerMenu3()
{
    $menu = [];
    return $menu;
}
