<?php

return [
    'login' => '/default/login',
    'signup' => '/default/signup',
    'change-password' => '/default/change-password',

    // cms
    'GET contents/search' => '/cms/search',
    'GET contents/<type:.+>/search' => '/cms/search',
    'GET contents/<type:.+>/<id:.+>' => '/cms/content',
    'GET contents/<type:.+>' => '/cms/contents',

    // Bookings
    'GET bookings' => '/booking/index',
    'POST bookings' => '/booking/create',
    'PUT bookings/<id:\d+>' => '/booking/update',
    'DELETE bookings/<id:\d+>' => '/booking/delete',

    //custom
    'GET latest-apartments' => '/cms/latest-apartments',
    'POST listings/<page:\d+>' => '/cms/listings',
    'POST listings-compare' => '/cms/listings-compare',
    'POST similar-properties' => '/cms/similar-properties',
    'POST similar-offplans' => '/cms/similar-offplans',
    'GET available-times' => '/cms/available-times',
    'POST schedule-view' => '/cms/schedule-view',
    //form
    'POST contact-form/' => '/form/contact',
    'POST career-form/' => '/form/career',
    'POST list-property/' => '/form/list-property',
    'POST list-with-us/' => '/form/list-with-us',
    'POST subscribe/' => '/form/subscribe',
    'POST interest-form/' => '/form/interest-form',

    // media
    'POST media/image' => '/media/upload-image',
    'POST media/file' => '/media/upload-file',

    //wishlist
    'POST add-to-wishlist/' => '/wishlist/add-to-wishlist',

    //Forgot Password
    'POST sendforgotemail/' => '/default/send-forgot-email',
    'GET emailforgotten/' => '/default/email-forgotten',
    'GET changepassword/' => '/default/change-password',
    'POST setnewpassword/' => '/default/set-new-password',


];
