<?php

return [
    'POST login' => '/default/login',
    'POST uploadImage' => '/default/upload-image',

    // admin
    'GET admins' => '/admin/index',
    'POST admins' => '/admin/create',
    'PUT admins/<id:\d+>' => '/admin/update',
    'DELETE admins/<id:\d+>' => '/admin/delete',

    // Bookings
    'GET bookings' => '/booking/index',
    'POST bookings' => '/booking/create',
    'PUT bookings/<id:\d+>' => '/booking/update',
    'DELETE bookings/<id:\d+>' => '/booking/delete',

    // Requests
    'GET requests' => '/request/index',
    'POST requests' => '/request/create',
    'PUT requests/<id:\d+>' => '/request/update',
    'DELETE requests/<id:\d+>' => '/request/delete',

    // Lisiting Requests
    'GET listing-requests' => '/listing-request/index',
    'POST listing-requests' => '/listing-request/create',
    'PUT listing-requests/<id:\d+>' => '/listing-request/update',
    'DELETE listing-requests/<id:\d+>' => '/listing-request/delete',

    // Lisiting Requests
    'GET subscriber' => '/subscriber/index',
    'PUT subscriber/<id:\d+>' => '/subscriber/update',
    'DELETE subscriber/<id:\d+>' => '/subscriber/delete',


    // Type List Requests
    'GET type-list' => '/type-list/index',
    'POST type-list' => '/type-list/create',
    'PUT type-list/<id:\d+>' => '/type-list/update',
    'DELETE type-list/<id:\d+>' => '/type-list/delete',


    // Newsletter
    'GET newsletter' => '/newsletter/index',
    'POST newsletter' => '/newsletter/create',
    'PUT newsletter/<id:\d+>' => '/newsletter/update',
    'POST updatenewsletter' => '/newsletter/update-newsletter',
    'POST addnewsletter' => '/newsletter/add-newsletter',
    'DELETE newsletter/<id:\d+>' => '/newsletter/delete',
    'POST sendnewsletter' => '/newsletter/send-newsletter',

    // EmailSent
    'GET emailsent' => '/email-sent/index',

    // category
    'GET categories' => '/category/index',
    'POST categories' => '/category/create',
    'PUT categories/<id:\d+>' => '/category/update',
    'DELETE categories/<id:\d+>' => '/category/delete',

    // content
    'GET contents' => '/content/index',
    'POST contents' => '/content/create',
    'PUT contents/<id:\d+>' => '/content/update',
    'DELETE contents/<id:\d+>' => '/content/soft-delete',

    // tag
    'GET tags' => '/tag/index',
    'POST tags' => '/tag/create',
    'PUT tags/<id:\d+>' => '/tag/update',
    'DELETE tags/<id:\d+>' => '/tag/delete',

    // seo
    'GET seo' => '/seo/index',
    'POST seo' => '/seo/create',
    'PUT seo/<id:\d+>' => '/seo/update',
    'DELETE seo/<id:\d+>' => '/seo/delete',

    // Statistics
    'GET statistic' => '/statistic/numbers',
    'GET statistic/bookings' => '/statistic/bookings',

    // friendly url
    'GET friendlyUrl' => '/friendly-url/index',
    'POST friendlyUrl' => '/friendly-url/create',
    'PUT friendlyUrl/<id:\d+>' => '/friendly-url/update',
    'DELETE friendlyUrl/<id:\d+>' => '/friendly-url/delete',

    // media
    'POST media/image' => '/media/upload-image',
    'POST media/file' => '/media/upload-file',

    //PixxiCrm
    'POST pixxi/sync-pixxicrm' => '/pixxi/sync-pixxicrm',

    // settings
    'GET settings/references' => '/setting/references',
    'POST settings/references' => '/setting/save-reference',
    'GET settings/system' => '/setting/system',
    'POST settings/system' => '/setting/save-system',
];
