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
            'sub' => []
        ],
    ];
    return $menu;
}

function footer1()
{
    $menu = [];

    //projects sub-menu
    // $refrenceCategories = Setting::reference("cms.categories.global-projects.countries");
    // $countriesParent = Category::findOne($refrenceCountries->value);
    $categories = Category::find()->where(['type' => 'apartments', 'status' => CategoryStatus::ACTIVE->value])->andWhere(['not', ['parent_id' => null]])->with(['local'])->all();
    $array = [];
    foreach ($categories as $category) {
        $array[] = ['label' => $category->local->title, 'url' => Url::to(["/frontend/default/projects", "category" => $category->local->title, "id" => $category->id], true), 'sub' => []];
    }
    $menu = $array;


    return $menu;
}

function footer2()
{
    $menu = [
        [
            'label' => 'Mortgage Service',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Property Management',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'List Your Property',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Value Your Property',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Legal Services',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'PR Services',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Interior Design',
            'url' => '#',
            'sub' => []
        ],
    ];
    return $menu;
}
function footer3()
{
    $menu = [
        [
            'label' => 'Who We Are',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Meet The Team',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Latest Insights',
            'url' => '#',
            'sub' => []
        ],
        [
            'label' => 'Join Us',
            'url' => '#',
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

        $array[] = ['label' => $office->local->title, 'url' => $office->attrs['location_link'], 'sub' => []];
    }
    $menu = $array;


    return $menu;
}
