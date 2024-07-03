<?php

return [
    '' => '/default/index',
    'Login' => '/default/login',
    'Logout' => '/default/logout',
    'signup' => '/default/signup',
    'forgotpassword' => '/default/forgot-password',
    'list-with-us' => '/default/list-with-us',
    'profile' => '/default/profile',
    'latest-insights' => '/default/blogs',
    'wishlist' => '/default/wishlist',
    'listings/<type:.+>' => '/default/listings',
    'off-plan' => '/default/off-plan',
    'about' => '/default/about',
    'contact' => '/default/contact',
    'team' => '/default/our-team',
    'careers' => '/default/careers',
    'property-management' => '/default/property-management',
    'mortage-calculator' => '/default/mortage-calculator',
    'compare/<idFirst:\d+>/<idSecond:\d+>' => '/default/compare',
    'emailforgotten/' => '/default/email-forgotten',
    'changepassword/' => '/default/change-password',
    // [
    //     "route" => "/default/content",
    //     "pattern" => "About",
    //     "defaults" => [
    //         "id" => "cms.contents.default.about",
    //     ],
    // ],
    // 'Contents/<id:.+>' => '/default/content',
];
