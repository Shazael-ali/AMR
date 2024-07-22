<?php

use app\enums\CategoryStatus;
use app\enums\ContentStatus;
use app\models\Category;
use app\models\Content;
use app\models\Setting;
use yii\helpers\Url;

function navMenu()
{
    $menu = [
        [
            'label' => 'Buy',
            'url' => Url::to(['/listings/Buy'], true),
            'sub' => []
        ],
        [
            'label' => 'Rent',
            'url' => Url::to(['/listings/Rent'], true),
            'sub' => []
        ],
        [
            'label' => 'Offplan',
            'url' => Url::to(['/default/off-plan'], true),
            'sub' => []
        ],
        [
            'label' => 'Mortgage Calculator',
            'url' => Url::to(['/default/mortage-calculator'], true),
            'sub' => []
        ],
        [
            'label' => 'Services',
            'url' => Url::to(['/default/services'], true),
            'sub' => []
        ],
        [
            'label' => 'Explore More',
            'url' => Url::to(['/default/about'], true),
            'sub' => [
                [
                    'label' => 'Who We Are',
                    'url' => Url::to(['/default/about'], true),
                    'sub' => []
                ],
                [
                    'label' => 'Meet The Team',
                    'url' => Url::to(['/default/our-team'], true),
                    'sub' => []
                ],
                [
                    'label' => 'Latest Insights',
                    'url' =>  Url::to(['/default/blogs'], true),
                    'sub' => []
                ],
                [
                    'label' => 'Join Us',
                    'url' => Url::to(['/default/careers'], true),
                    'sub' => []
                ]
            ]
        ],
    ];
    // services sub menu
    $array = [];
    $services = Content::find()->where(['type' => 'services', 'status' => ContentStatus::ACTIVE->value])->all();
    foreach ($services as $service) {
        $array[] = ['label' => $service->local->title, 'url' => $service->url, 'sub' => []];
    }
    $menu[4]['sub'] = $array;

    return $menu;
}

function footer1()
{
    $menu = [
        [
            'label' => 'Buy',
            'url' => Url::to(['/listings/Buy'], true),
            'sub' => []
        ],
        [
            'label' => 'Rent',
            'url' => Url::to(['/listings/Rent'], true),
            'sub' => []
        ],
        [
            'label' => 'Offplan',
            'url' => Url::to(['/default/off-plan'], true),
            'sub' => []
        ]
    ];

    return $menu;
}

function footer2()
{
    $menu = [
        [
            'label' => 'Mortgage Service',
            'url' => Url::to(['/default/mortage-calculator'], true),
            'sub' => []
        ],
        [
            'label' => 'List Your Property',
            'url' => Url::to(['/default/property-management'], true),
            'sub' => []
        ]
    ];
    // services sub menu
    $services = Content::find()->where(['type' => 'services', 'status' => ContentStatus::ACTIVE->value])->all();
    foreach ($services as $service) {
        $menu[] = ['label' => $service->local->title, 'url' => $service->url, 'sub' => []];
    }

    return $menu;
}

function footer3()
{
    $menu = [
        [
            'label' => 'Who We Are',
            'url' => Url::to(['/default/about'], true),
            'sub' => []
        ],
        [
            'label' => 'Meet The Team',
            'url' => Url::to(['/default/our-team'], true),
            'sub' => []
        ],
        [
            'label' => 'Latest Insights',
            'url' =>  Url::to(['/default/blogs'], true),
            'sub' => []
        ],
        [
            'label' => 'Join Us',
            'url' => Url::to(['/default/careers'], true),
            'sub' => []
        ],
    ];
    return $menu;
}

function footer4()
{
    $menu = [];

    $offices = Content::find()->where(['type' => 'offices', 'status' => ContentStatus::ACTIVE->value])->with(['local'])->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC])->all();
    $array = [];
    foreach ($offices as $office) {

        $array[] = ['label' => $office->local->title, 'url' => $office->attrs['map_link'], 'target' => '_blank', 'sub' => []];
        // $array[] = [
        //     'label' => $office->local->title,
        //     'url' => ['href' => $office->attrs['map_link'], 'target' => '_blank'],
        //     'sub' => []
        // ];
    }
    $menu = $array;


    return $menu;
}
