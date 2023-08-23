<?php

return [
    'api/login' => '/default/login',
    // cms
    'GET api/contents/search' => '/cms/search',
    'GET api/contents/<type:.+>/search' => '/cms/search',
    'GET api/contents/<type:.+>/<id:.+>' => '/cms/content',
    'GET api/contents/<type:.+>' => '/cms/contents',

    //form 
    'POST api/send-form/' => '/form/form',

    // media
    'POST api/media/image' => '/media/upload-image',
    'POST api/media/file' => '/media/upload-file',

    // default
    'api/<controller>/<action>' => '/<controller>/<action>',
    'api/<controller>' => '/<controller>/index',
    'api' => '/default/index',
];
