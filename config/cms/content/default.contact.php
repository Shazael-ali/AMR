<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->max(1);
$setting->local()->field("banner_title")->label("Banner Title")->type("string");
$setting->local()->field("banner_subtitle")->label("Banner Subtitle")->type("string");

$setting->col1()->field('banner_image')->label('Banner Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);

return $setting();
