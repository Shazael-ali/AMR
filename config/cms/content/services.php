<?php

use app\lib\cms\ContentType;

$setting = new ContentType();

$setting->linked();
$setting->local()->field("banner_title")->label("Banner Title")->type("string");
$setting->local()->field("banner_subtitle")->label("Banner Subtitle")->type("string");
$setting->local()->field("head_title")->label("Head Title")->type("string");
$setting->local()->field("head_subtitle")->label("Head Subtitle")->type("text");
$setting->local()->field("section1_text")->label("Section 1 text")->type("text");


$setting->col1()->field('banner_image')->label('Banner Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);
$setting->col2()->field('section1_image')->label('Section 1 Image')->type('image')->prop("accept", ['image/jpeg', 'image/png']);

return $setting();
