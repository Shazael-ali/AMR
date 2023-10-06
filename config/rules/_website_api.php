<?php

return [
    'login' => '/default/login',
    'signup' => '/default/signup',

    // cms
    'GET contents/search' => '/cms/search',
    'GET contents/<type:.+>/search' => '/cms/search',
    'GET contents/<type:.+>/<id:.+>' => '/cms/content',
    'GET contents/<type:.+>' => '/cms/contents',

    //custom
    'GET latest-apartments' => '/cms/latest-apartments',

    //form 
    'POST send-form/' => '/form/form',
    'POST list-property/' => '/form/list-property',

    // media
    'POST media/image' => '/media/upload-image',
    'POST media/file' => '/media/upload-file',


];
